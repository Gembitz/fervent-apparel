<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login web.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Tampilkan halaman registrasi web.
     */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * Proses login untuk request Web (Form submit session-based) maupun API (JSON-based).
     */
    public function login(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $credentials = $request->validated();
        $remember = $request->boolean('remember');
        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        // Perlindungan brute-force: maksimal 5 percobaan per menit
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $message = "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.";

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $message,
                ], 429);
            }

            return back()->withInput($request->only('email', 'remember'))->withErrors([
                'email' => $message,
            ]);
        }

        $normalizedEmail = strtolower(trim($credentials['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$normalizedEmail])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kredensial yang diberikan tidak cocok dengan data kami.',
                ], 401);
            }

            return back()->withInput($request->only('email', 'remember'))->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        // Cek apakah akun dinonaktifkan oleh admin
        if (isset($user->is_active) && ! $user->is_active) {
            $inactiveMsg = 'Akun Anda sedang dinonaktifkan. Silakan hubungi layanan pelanggan.';
            if ($request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $inactiveMsg], 403);
            }

            return back()->withInput($request->only('email', 'remember'))->withErrors([
                'email' => $inactiveMsg,
            ]);
        }

        // Reset rate limiter jika login sukses
        RateLimiter::clear($throttleKey);

        // Jika request dari Web browser (Session-based Auth)
        if (! $request->wantsJson()) {
            Auth::login($user, $remember);
            $request->session()->regenerate();

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.products.index'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
            }

            return redirect()->intended(route('home'))->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        // Jika request dari API / Rest Client (Token-based Auth)
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'poin_reward' => $user->poin_reward,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ],
        ], 200);
    }

    /**
     * Registrasi pengguna baru (Web & API).
     */
    public function register(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => strip_tags(trim($validated['name'])),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            // Security: Registrasi publik WAJIB selalu menjadi 'pelanggan' (mencegah Privilege Escalation)
            'role' => 'pelanggan',
            'is_active' => true,
        ]);

        // Memicu event Registered secara aman agar kegagalan SMTP tidak menggagalkan registrasi & auto-login
        $emailSent = true;
        try {
            event(new Registered($user));
        } catch (\Throwable $e) {
            $emailSent = false;
            Log::warning("Gagal mengirim email verifikasi ke {$user->email}: " . $e->getMessage());
        }

        if (! $request->wantsJson()) {
            Auth::login($user);
            $request->session()->regenerate();

            $msg = $emailSent
                ? 'Akun berhasil dibuat! Silakan cek kotak masuk email Anda untuk melakukan verifikasi.'
                : 'Akun berhasil dibuat dan Anda sudah masuk! Pengiriman email verifikasi sedang terkendala, silakan coba kirim ulang nanti.';

            return redirect()->route('verification.notice')->with('success', $msg);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'Registrasi berhasil.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'poin_reward' => $user->poin_reward,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ],
        ], 201);
    }

    /**
     * Tampilkan pemberitahuan verifikasi email.
     */
    public function showVerificationNotice(Request $request): View|RedirectResponse
    {
        return $request->user()->hasVerifiedEmail()
            ? redirect()->route('home')
            : view('auth.verify-email');
    }

    /**
     * Tangani link verifikasi email yang diklik pengguna dari kotak masuk.
     */
    public function verifyEmail(Request $request, $id, $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Verifikasi kesesuaian hash sha1 dari email pengguna
        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            abort(403, 'Tautan verifikasi tidak sah.');
        }

        // Security (Anti Ban Bypass): Tolak akses & jangan login otomatis jika akun berstatus suspended
        if (isset($user->is_active) && ! $user->is_active) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan (suspended). Silakan hubungi layanan pelanggan.',
            ]);
        }

        // Tandai email terverifikasi jika belum
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new \Illuminate\Auth\Events\Verified($user));
        }

        // Login otomatis pengguna di perangkat/browser yang membuka link
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Selamat, email Anda berhasil diverifikasi! Akun Anda kini aktif sepenuhnya.');
    }

    /**
     * Kirim ulang link verifikasi email.
     */
    public function resendVerificationEmail(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'info',
                    'message' => 'Email sudah terverifikasi sebelumnya.',
                ], 200);
            }

            return redirect()->route('home');
        }

        $request->user()->sendEmailVerificationNotification();

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Tautan verifikasi email baru telah dikirimkan.',
            ], 200);
        }

        return back()->with('status', 'verification-link-sent');
    }

    /**
     * Logout pengguna (Web & API).
     */
    public function logout(Request $request): JsonResponse|RedirectResponse
    {
<<<<<<< HEAD
        $user = $request->user();

        // 1. Cabut Sanctum Bearer Token terlebih dahulu sebelum logout session
        if ($user && method_exists($user, 'currentAccessToken') && $user->currentAccessToken()) {
            $token = $user->currentAccessToken();
            if (method_exists($token, 'delete')) {
                $token->delete();
            }
        }

        // 2. Logout Web Session hanya jika request memiliki session aktif (bukan API stateless)
        if ($request->hasSession()) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }
=======
        // Logout Web Session & Reset Keranjang Pengguna
        if (Auth::check()) {
            $userId = Auth::id();
            \App\Models\Keranjang::where('user_id', $userId)->delete();
            $request->session()->forget('cart');

            Auth::logout();
>>>>>>> 71a9c440aa3728717a19a681ca6e72de89f2171e
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Logout berhasil. Sesi/Token telah dicabut.',
            ], 200);
        }

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    /**
     * Tampilkan halaman profil pengguna beserta daftar alamat & riwayat pesanan (Web).
     */
    public function profile(): View
    {
        $user = Auth::user();
        $userAddresses = \App\Models\AlamatPengiriman::where('user_id', $user->id)
            ->orderByDesc('is_utama')
            ->orderBy('id_alamat', 'asc')
            ->get();

        if ($userAddresses->isEmpty()) {
            $default = \App\Models\AlamatPengiriman::create([
                'user_id'         => $user->id,
                'label'           => 'Rumah Utama',
                'nama_penerima'   => $user->name,
                'nomor_telepon'   => $user->nomor_telepon ?? '0812-3456-7890',
                'provinsi'        => 'Jawa Tengah',
                'kota'            => 'Semarang',
                'kecamatan'       => 'Semarang Tengah',
                'kode_pos'        => '50135',
                'alamat_lengkap'  => 'Jl. Pandanaran No. 58, RT 02 / RW 04',
                'catatan_patokan' => 'Pagar putih dekat minimarket',
                'koordinat_gps'   => '-6.9904, 110.4229',
                'is_utama'        => true,
            ]);
            $userAddresses = collect([$default]);
        }

        $ordersRaw = \App\Models\Pesanan::with([
            'detailPesanan.varianSku.produk.kategori',
            'pembayaran',
            'pengiriman',
            'alamatPengiriman',
            'returAktif',
        ])
            ->where('user_id', $user->id)
            ->latest('id_pesanan')
            ->get();

        $reviewedRatings = \App\Models\UlasanProduk::where('user_id', $user->id)
            ->pluck('rating', 'produk_id');

        $formattedOrders = $ordersRaw->map(function ($order) use ($reviewedRatings) {
            $statusPesanan = strtolower($order->status_pesanan ?? 'pending');
            $statusBayar = strtolower($order->pembayaran?->status_bayar ?? 'unpaid');
            $retur = $order->returAktif;

            $category = 'packed';
            $statusLabel = 'Dikemas (Sedang Disiapkan)';

            if (in_array($statusPesanan, ['dibatalkan', 'cancelled', 'kadaluarsa', 'expire'])) {
                $category = 'cancelled';
                $statusLabel = 'Dibatalkan';
            } elseif (in_array($statusPesanan, ['pengembalian', 'return', 'refund'])) {
                $category = 'return';
                $statusLabel = $retur?->status_label ?? 'Pengembalian Barang / Dana';
            } elseif ($statusPesanan === 'selesai' || in_array($statusBayar, ['selesai', 'completed'])) {
                $category = 'delivered';
                $statusLabel = 'Pesanan Selesai';
            } elseif ($statusPesanan === 'dikirim' || in_array($order->pengiriman?->status_pengiriman, ['shipping', 'dikirim', 'on_delivery'])) {
                $category = 'shipping';
                $statusLabel = 'Sedang Dikirim';
            } elseif ($statusPesanan === 'diproses' || in_array($statusBayar, ['paid', 'settlement'])) {
                $category = 'packed';
                $statusLabel = 'Dikemas (Siap Dikirim)';
            } else {
                $category = 'unpaid';
                $statusLabel = 'Belum Bayar (Menunggu Pembayaran)';
            }

            $items = $order->detailPesanan->map(function ($detail) use ($reviewedRatings) {
                $prod = $detail->varianSku?->produk;
                $var = $detail->varianSku;
                $subtotalVal = (float) ($detail->subtotal_harga ?: (($prod?->harga_dasar ?? 0) * $detail->kuantitas));
                $hasReviewed = $prod ? $reviewedRatings->has($prod->id_produk) : false;

                return [
                    'detail_id'      => $detail->id_detail_pesanan,
                    'produk_id'      => $prod?->id_produk,
                    'produk_slug'    => $prod?->slug,
                    'has_reviewed'   => $hasReviewed,
                    'user_rating'    => $hasReviewed ? (int) $reviewedRatings->get($prod->id_produk) : null,
                    'name'           => $prod?->nama_produk ?? 'Pakaian Fervent',
                    'category'       => $prod?->kategori?->nama_kategori ?? 'Koleksi Fervent',
                    'color'          => $var?->warna ?? '#1B2A4A',
                    'size'           => $var?->ukuran ?? 'All Size',
                    'qty'            => (int) $detail->kuantitas,
                    'price'          => (float) ($prod?->harga_dasar ?? 0),
                    'subtotal'       => $subtotalVal,
                    'priceFormatted' => 'Rp' . number_format($subtotalVal, 0, ',', '.'),
                    'image'          => $prod?->gambar_url ?: 'https://images.unsplash.com/photo-1584273143981-41c073dfe8f8?auto=format&fit=crop&w=300&q=80',
                ];
            })->values()->all();

            $metode = strtoupper(str_replace('_', ' ', $order->pembayaran?->metode_bayar ?? $order->metode_pembayaran_dipilih ?? 'QRIS'));
            $shippingCost = (float) ($order->pengiriman?->ongkos_kirim ?? 0);
            $paidTotalWithPoints = (float) $order->total_tagihan + (float) ($order->potongan_poin ?? 0);
            $maxRefundable = max(0, $paidTotalWithPoints - $shippingCost);
            if ($maxRefundable <= 0 && $paidTotalWithPoints > 0) {
                $maxRefundable = $paidTotalWithPoints;
            }

            $hasActiveReturn = $retur && in_array($retur->status_retur, ['menunggu_konfirmasi', 'disetujui', 'barang_dikirim', 'refund_selesai'], true);
            $canReturn = in_array($statusPesanan, ['dikirim', 'selesai'], true) && ! $hasActiveReturn;
            $canConfirmReceived = ($statusPesanan === 'dikirim');
            $canReviewOrder = in_array($statusPesanan, \App\Http\Controllers\UlasanController::ELIGIBLE_ORDER_STATUSES, true);

            return [
                'id'                 => $order->id_pesanan,
                'kode_pesanan'       => $order->kode_pesanan,
                'date'               => $order->created_at ? $order->created_at->translatedFormat('d M Y, H:i') . ' WIB' : date('d M Y, H:i') . ' WIB',
                'status'             => $category,
                'statusPesanan'      => $statusPesanan,
                'statusBayar'        => $statusBayar,
                'statusLabel'        => $statusLabel,
                'courier'            => $order->pengiriman?->nama_kurir ?: 'JNE Express',
                'trackingNumber'     => $order->pengiriman?->nomor_resi ?: ('FRV' . date('Ymd', strtotime($order->created_at)) . $order->id_pesanan),
                'estimatedArrival'   => 'Estimasi 2-3 hari kerja',
                'total'              => (float) $order->total_tagihan,
                'shippingCost'       => $shippingCost,
                'maxRefundable'      => $maxRefundable,
                'totalFormatted'     => 'Rp' . number_format($order->total_tagihan, 0, ',', '.'),
                'paymentMethod'      => $metode,
                'poinDigunakan'      => (int) ($order->poin_digunakan ?? 0),
                'vaNumber'           => $order->pembayaran?->va_number ?: ($order->pembayaran?->bill_key ?? null),
                'qrCodeUrl'          => $order->pembayaran?->qr_code_url ?? null,
                'paymentUrl'         => route('checkout.success', ['id' => $order->id_pesanan]),
                'canReturn'          => $canReturn,
                'canConfirmReceived' => $canConfirmReceived,
                'canReviewOrder'     => $canReviewOrder,
                'retur'              => $retur ? [
                    'id_retur'             => $retur->id_retur,
                    'kode_retur'           => $retur->kode_retur,
                    'alasan'               => $retur->alasan,
                    'deskripsi'            => $retur->deskripsi,
                    'metode_refund'        => $retur->metode_refund,
                    'metode_refund_label'  => $retur->metode_refund_label,
                    'tujuan_penyedia'      => $retur->tujuan_penyedia,
                    'tujuan_nomor'         => $retur->tujuan_nomor,
                    'tujuan_nama'          => $retur->tujuan_nama,
                    'nominal_refund'       => (float) $retur->nominal_refund,
                    'nominal_formatted'    => 'Rp' . number_format($retur->nominal_refund, 0, ',', '.'),
                    'poin_refund'          => (int) $retur->poin_refund,
                    'status_retur'         => $retur->status_retur,
                    'status_label'         => $retur->status_label,
                    'resi_retur'           => $retur->resi_retur,
                    'kurir_retur'          => $retur->kurir_retur,
                    'referensi_refund'     => $retur->referensi_refund,
                    'catatan_admin'        => $retur->catatan_admin,
                    'bukti_foto_url'       => $retur->bukti_foto_url,
                    'dana_dikembalikan_at' => $retur->dana_dikembalikan_at?->translatedFormat('d M Y, H:i') . ' WIB',
                    'created_at'           => $retur->created_at?->translatedFormat('d M Y, H:i') . ' WIB',
                ] : null,
                'items'              => $items,
            ];
        })->values()->all();

        $pointTransactions = \App\Models\PointTransaction::where('user_id', $user->id)
            ->latest('id')
            ->limit(20)
            ->get();

        return view('auth.profile', compact('userAddresses', 'formattedOrders', 'pointTransactions'));
    }

    /**
     * Mendapatkan profil pengguna yang sedang login (API).
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'status' => 'success',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'poin_reward' => $user->poin_reward,
                ],
            ],
        ], 200);
    }
}
