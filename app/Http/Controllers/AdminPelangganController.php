<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminPelangganController extends Controller
{
    /**
     * Menampilkan daftar pelanggan dengan filter status, verifikasi email, pencarian, dan pengurutan.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = User::query()
            ->where('role', 'pelanggan')
            ->with('alamatUtama')
            ->withCount('pesanan')
            ->withSum(['pesanan as total_belanja' => function ($q) {
                $q->whereNotIn('status_pesanan', ['dibatalkan', 'cancelled', 'kadaluarsa']);
            }], 'total_tagihan');

        // Filter status akun: all | active | inactive
        $status = $request->query('status', 'all');
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        // Filter verifikasi email: all | verified | unverified
        $verified = $request->query('verified', 'all');
        if ($verified === 'verified') {
            $query->whereNotNull('email_verified_at');
        } elseif ($verified === 'unverified') {
            $query->whereNull('email_verified_at');
        }

        // Pencarian nama, email, atau nomor telepon di alamat pengiriman (cross-DB: PostgreSQL, MySQL, SQLite)
        if ($request->filled('search')) {
            $searchLike = '%' . strtolower(trim($request->query('search'))) . '%';
            $query->where(function ($q) use ($searchLike) {
                $q->whereRaw('LOWER(name) LIKE ?', [$searchLike])
                  ->orWhereRaw('LOWER(email) LIKE ?', [$searchLike])
                  ->orWhereHas('alamatPengiriman', function ($aq) use ($searchLike) {
                      $aq->whereRaw('LOWER(nomor_telepon) LIKE ?', [$searchLike])
                         ->orWhereRaw('LOWER(kota) LIKE ?', [$searchLike]);
                  });
            });
        }

        // Pengurutan data
        $sort = $request->query('sort', 'terbaru');
        match ($sort) {
            'terlama'           => $query->oldest('id'),
            'poin_tertinggi'    => $query->orderByDesc('poin_reward'),
            'pesanan_terbanyak' => $query->orderByDesc('pesanan_count'),
            'belanja_terbanyak' => $query->orderByRaw('COALESCE(total_belanja, 0) DESC'),
            'nama_asc'          => $query->orderBy('name', 'asc'),
            default             => $query->latest('id'),
        };

        $pelanggans = $query->paginate(15)->withQueryString();

        // Statistik ringkasan pelanggan
        $stats = [
            'total_pelanggan'        => User::where('role', 'pelanggan')->count(),
            'pelanggan_aktif'        => User::where('role', 'pelanggan')->where('is_active', true)->count(),
            'pelanggan_nonaktif'     => User::where('role', 'pelanggan')->where('is_active', false)->count(),
            'pelanggan_terverifikasi' => User::where('role', 'pelanggan')->whereNotNull('email_verified_at')->count(),
            'pelanggan_baru_bulan_ini' => User::where('role', 'pelanggan')
                ->where('created_at', '>=', now()->startOfMonth())
                ->count(),
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data'    => $pelanggans,
                'stats'   => $stats,
            ]);
        }

        return view('admin.customers.index', compact('pelanggans', 'stats'));
    }

    /**
     * Menampilkan detail lengkap satu pelanggan beserta alamat, riwayat pesanan, dan ringkasan transaksi.
     */
    public function show(Request $request, int $id): View|JsonResponse
    {
        $pelanggan = User::where('role', 'pelanggan')
            ->with([
                'alamatPengiriman' => fn ($q) => $q->orderByDesc('is_utama')->orderBy('id_alamat'),
                'pesanan' => fn ($q) => $q->with(['pembayaran', 'pengiriman'])->latest('id_pesanan')->limit(20),
                'keranjang.produk',
            ])
            ->withCount('pesanan')
            ->findOrFail($id);

        $totalBelanja = (float) $pelanggan->pesanan()
            ->whereNotIn('status_pesanan', ['dibatalkan', 'cancelled', 'kadaluarsa'])
            ->sum('total_tagihan');

        $pesananSelesai = $pelanggan->pesanan()
            ->where('status_pesanan', 'selesai')
            ->count();

        $ringkasan = [
            'total_pesanan'   => $pelanggan->pesanan_count,
            'pesanan_selesai' => $pesananSelesai,
            'total_belanja'   => $totalBelanja,
            'rata_rata_order' => $pelanggan->pesanan_count > 0 ? round($totalBelanja / $pelanggan->pesanan_count) : 0,
            'item_keranjang'  => (int) $pelanggan->keranjang->sum('kuantitas'),
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'success'   => true,
                'data'      => $pelanggan,
                'ringkasan' => $ringkasan,
            ]);
        }

        return view('admin.customers.show', compact('pelanggan', 'ringkasan'));
    }

    /**
     * Menambahkan data pelanggan baru secara manual oleh Admin.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'    => ['required', 'string', 'min:8'],
            'poin_reward' => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
            'verified'    => ['nullable', 'boolean'],
        ], [
            'name.required'     => 'Nama pelanggan wajib diisi.',
            'email.required'    => 'Email pelanggan wajib diisi.',
            'email.unique'      => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal 8 karakter.',
        ]);

        $pelanggan = User::create([
            'name'              => trim($validated['name']),
            'email'             => strtolower(trim($validated['email'])),
            'password'          => Hash::make($validated['password']),
            'role'              => 'pelanggan',
            'poin_reward'       => (int) ($validated['poin_reward'] ?? 0),
            'is_active'         => array_key_exists('is_active', $validated) ? (bool) $validated['is_active'] : true,
        ]);

        if (! empty($validated['verified'])) {
            $pelanggan->forceFill(['email_verified_at' => now()])->save();
        }

        $message = "Pelanggan {$pelanggan->name} berhasil ditambahkan.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data'    => $pelanggan,
            ], 201);
        }

        return redirect()->route('admin.customers.index')->with('success', $message);
    }

    /**
     * Memperbarui data profil, poin reward, status aktif, atau kata sandi pelanggan.
     */
    public function update(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        if ($request->has('email')) {
            $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'email'       => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pelanggan->id)],
            'poin_reward' => ['nullable', 'integer', 'min:0'],
            'is_active'   => ['nullable', 'boolean'],
            'password'    => ['nullable', 'string', 'min:8'],
        ], [
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $pelanggan->name = trim($validated['name']);
        $pelanggan->email = strtolower(trim($validated['email']));

        $requestedPoints = null;
        if (array_key_exists('poin_reward', $validated) && $validated['poin_reward'] !== null) {
            $requestedPoints = (int) $validated['poin_reward'];
        }

        if (array_key_exists('is_active', $validated) && $validated['is_active'] !== null) {
            $pelanggan->is_active = (bool) $validated['is_active'];
        }

        if (! empty($validated['password'])) {
            $pelanggan->password = Hash::make($validated['password']);
        }

        $pelanggan->save();

        // Catat mutasi poin ke ledger point_transactions jika poin_reward diubah melalui edit profil
        if ($requestedPoints !== null && $requestedPoints !== (int) $pelanggan->poin_reward) {
            app(\App\Services\RewardPointService::class)->adminAdjust(
                $pelanggan,
                'set',
                $requestedPoints,
                'Penyesuaian poin melalui Edit Profil Pelanggan oleh Admin'
            );
        }

        $message = "Data pelanggan {$pelanggan->name} berhasil diperbarui.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data'    => $pelanggan->fresh(),
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Mengaktifkan atau menonaktifkan (suspend) akun pelanggan.
     */
    public function toggleStatus(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        $pelanggan->is_active = ! $pelanggan->is_active;
        $pelanggan->save();

        // Jika akun baru saja dinonaktifkan, cabut seluruh token Sanctum & sesi login aktif
        if (! $pelanggan->is_active) {
            if (method_exists($pelanggan, 'tokens')) {
                $pelanggan->tokens()->delete();
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('sessions')) {
                DB::table('sessions')->where('user_id', $pelanggan->id)->delete();
            }
        }

        $statusLabel = $pelanggan->is_active ? 'diaktifkan kembali' : 'dinonaktifkan (suspended)';
        $message = "Akun pelanggan {$pelanggan->name} berhasil {$statusLabel}.";

        if ($request->wantsJson()) {
            return response()->json([
                'success'   => true,
                'message'   => $message,
                'is_active' => $pelanggan->is_active,
                'data'      => $pelanggan,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Penyesuaian poin reward pelanggan (mode: add, subtract, set) dengan pencatatan ledger.
     */
    public function updatePoints(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'mode'   => ['required', 'in:add,subtract,set'],
            'amount' => ['required', 'integer', 'min:0'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        $newPoints = app(\App\Services\RewardPointService::class)->adminAdjust(
            $pelanggan,
            $validated['mode'],
            (int) $validated['amount'],
            $validated['reason'] ?? null
        );

        $message = "Poin reward {$pelanggan->name} diperbarui menjadi " . number_format($newPoints, 0, ',', '.') . ' poin.';

        if ($request->wantsJson()) {
            return response()->json([
                'success'     => true,
                'message'     => $message,
                'poin_reward' => $newPoints,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Verifikasi email pelanggan secara manual oleh Admin.
     */
    public function verifyEmail(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        if (! $pelanggan->hasVerifiedEmail()) {
            $pelanggan->forceFill(['email_verified_at' => now()])->save();
        }

        $message = "Email pelanggan {$pelanggan->name} berhasil diverifikasi.";

        if ($request->wantsJson()) {
            return response()->json([
                'success'           => true,
                'message'           => $message,
                'email_verified_at' => $pelanggan->email_verified_at,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Menghapus akun pelanggan secara permanen (dilindungi jika sudah memiliki riwayat pesanan).
     */
    public function destroy(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        if ($pelanggan->id === Auth::id()) {
            $msg = 'Anda tidak dapat menghapus akun Anda sendiri.';
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : redirect()->back()->with('error', $msg);
        }

        // Lindungi integritas data transaksi & laporan keuangan
        if ($pelanggan->pesanan()->exists()) {
            $msg = "Pelanggan {$pelanggan->name} tidak dapat dihapus permanen karena memiliki riwayat pesanan. Gunakan fitur Nonaktifkan Akun sebagai gantinya.";
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $msg], 422)
                : redirect()->back()->with('error', $msg);
        }

        $nama = $pelanggan->name;

        DB::transaction(function () use ($pelanggan) {
            $pelanggan->keranjang()->delete();
            $pelanggan->alamatPengiriman()->delete();
            $pelanggan->delete();
        });

        $message = "Akun pelanggan {$nama} berhasil dihapus secara permanen.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->route('admin.customers.index')->with('success', $message);
    }
}

