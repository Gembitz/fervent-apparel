<?php

namespace App\Http\Controllers;

use App\Models\AlamatPengiriman;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AlamatPengirimanController extends Controller
{
    /**
     * Mengambil seluruh daftar alamat pengiriman milik pelanggan yang login.
     */
    public function index(Request $request): JsonResponse
    {
        $userId = Auth::id();
        $alamats = AlamatPengiriman::where('user_id', $userId)
            ->orderByDesc('is_utama')
            ->latest('id_alamat')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar alamat pengiriman berhasil diambil.',
            'data'    => $alamats,
        ]);
    }

    /**
     * Menyimpan alamat pengiriman baru.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $userId = Auth::id();

        // Aturan Bisnis: Setiap pengguna dapat menyimpan maksimal 3 alamat
        $count = AlamatPengiriman::where('user_id', $userId)->count();
        if ($count >= 3) {
            $msg = 'Batas maksimal alamat tercapai. Setiap pengguna hanya dapat menyimpan maksimal 3 alamat (1 alamat utama dan 2 alamat alternatif).';
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                ], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        $validated = $request->validate([
            'label'           => 'nullable|string|max:50',
            'nama_penerima'   => 'required|string|max:100',
            'nomor_telepon'   => 'required|string|max:30',
            'provinsi'        => 'nullable|string|max:100',
            'kota'            => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kode_pos'        => 'nullable|string|max:10',
            'alamat_lengkap'  => 'required|string',
            'catatan_patokan' => 'nullable|string|max:255',
            'koordinat_gps'   => 'nullable|string|max:100',
            'is_utama'        => 'nullable|boolean',
        ], [
            'nama_penerima.required'  => 'Nama penerima wajib diisi.',
            'nomor_telepon.required'  => 'Nomor telepon / WhatsApp wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $alamat = DB::transaction(function () use ($userId, $validated) {
            // Cek apakah user sudah memiliki alamat sebelumnya
            $hasExistingAddress = AlamatPengiriman::where('user_id', $userId)->exists();

            // Jika ini alamat pertama atau user menandai sebagai utama
            $isUtama = !empty($validated['is_utama']) || !$hasExistingAddress;

            if ($isUtama) {
                // Nonaktifkan is_utama pada alamat lain milik user ini
                AlamatPengiriman::where('user_id', $userId)->update(['is_utama' => false]);
            }

            return AlamatPengiriman::create([
                'user_id'         => $userId,
                'label'           => $validated['label'] ?? 'Rumah',
                'nama_penerima'   => $validated['nama_penerima'],
                'nomor_telepon'   => $validated['nomor_telepon'],
                'provinsi'        => $validated['provinsi'] ?? null,
                'kota'            => $validated['kota'] ?? null,
                'kecamatan'       => $validated['kecamatan'] ?? null,
                'kode_pos'        => $validated['kode_pos'] ?? null,
                'alamat_lengkap'  => $validated['alamat_lengkap'],
                'catatan_patokan' => $validated['catatan_patokan'] ?? null,
                'koordinat_gps'   => $validated['koordinat_gps'] ?? null,
                'is_utama'        => $isUtama,
            ]);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat pengiriman berhasil ditambahkan.',
                'data'    => $alamat,
            ], 201);
        }

        return redirect()->back()->with('success', 'Alamat pengiriman berhasil ditambahkan.');
    }

    /**
     * Mengambil detail satu alamat pengiriman.
     */
    public function show(Request $request, $id): JsonResponse
    {
        $userId = Auth::id();
        $alamat = AlamatPengiriman::where('user_id', $userId)->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail alamat pengiriman berhasil diambil.',
            'data'    => $alamat,
        ]);
    }

    /**
     * Memperbarui alamat pengiriman.
     */
    public function update(Request $request, $id): JsonResponse|RedirectResponse
    {
        $userId = Auth::id();
        $alamat = AlamatPengiriman::where('user_id', $userId)->findOrFail($id);

        $validated = $request->validate([
            'label'           => 'nullable|string|max:50',
            'nama_penerima'   => 'sometimes|required|string|max:100',
            'nomor_telepon'   => 'sometimes|required|string|max:30',
            'provinsi'        => 'nullable|string|max:100',
            'kota'            => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kode_pos'        => 'nullable|string|max:10',
            'alamat_lengkap'  => 'sometimes|required|string',
            'catatan_patokan' => 'nullable|string|max:255',
            'koordinat_gps'   => 'nullable|string|max:100',
            'is_utama'        => 'nullable|boolean',
        ], [
            'nama_penerima.required'  => 'Nama penerima wajib diisi.',
            'nomor_telepon.required'  => 'Nomor telepon / WhatsApp wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $updatedAlamat = DB::transaction(function () use ($userId, $alamat, $validated) {
            if (!empty($validated['is_utama'])) {
                // Nonaktifkan alamat utama lain milik user ini
                AlamatPengiriman::where('user_id', $userId)
                    ->where('id_alamat', '!=', $alamat->id_alamat)
                    ->update(['is_utama' => false]);
            }

            $alamat->update($validated);
            return $alamat->fresh();
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat pengiriman berhasil diperbarui.',
                'data'    => $updatedAlamat,
            ]);
        }

        return redirect()->back()->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    /**
     * Menghapus alamat pengiriman.
     */
    public function destroy(Request $request, $id): JsonResponse|RedirectResponse
    {
        $userId = Auth::id();
        $alamat = AlamatPengiriman::where('user_id', $userId)->findOrFail($id);

        $wasUtama = $alamat->is_utama;
        $totalAlamat = AlamatPengiriman::where('user_id', $userId)->count();

        // Aturan Bisnis: Pengguna wajib memiliki minimal 1 alamat jika sudah pernah menyimpan
        if ($totalAlamat <= 1) {
            $msg = 'Anda wajib memiliki minimal 1 alamat utama pengiriman. Alamat ini tidak dapat dihapus, namun Anda dapat mengubah informasinya.';
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                ], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        $alamat->delete();

        // Jika alamat yang dihapus adalah alamat utama, otomatis jadikan alamat pertama yang tersisa sebagai utama
        if ($wasUtama) {
            $nextAlamat = AlamatPengiriman::where('user_id', $userId)->first();
            if ($nextAlamat) {
                $nextAlamat->update(['is_utama' => true]);
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat pengiriman berhasil dihapus.',
            ]);
        }

        return redirect()->back()->with('success', 'Alamat pengiriman berhasil dihapus.');
    }

    /**
     * Menetapkan alamat pengiriman sebagai alamat utama (default).
     */
    public function setUtama(Request $request, $id): JsonResponse|RedirectResponse
    {
        $userId = Auth::id();
        $alamat = AlamatPengiriman::where('user_id', $userId)->findOrFail($id);

        DB::transaction(function () use ($userId, $alamat) {
            AlamatPengiriman::where('user_id', $userId)->update(['is_utama' => false]);
            $alamat->update(['is_utama' => true]);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Alamat utama berhasil diperbarui.',
                'data'    => $alamat->fresh(),
            ]);
        }

        return redirect()->back()->with('success', 'Alamat utama berhasil diperbarui.');
    }
}

