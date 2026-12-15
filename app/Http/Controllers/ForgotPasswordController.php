<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetOtpMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /**
     * Langkah 1: Tampilkan halaman form input email lupa password.
     */
    public function showLinkRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Langkah 1 (POST): Buat kode OTP, simpan ke database, dan kirim ke email pengguna.
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
            'email.regex'    => 'Alamat email harus menggunakan domain yang valid.',
        ]);

        $email = strtolower(trim($request->email));
        $throttleKey = 'send-otp|' . $request->ip() . '|' . $email;

        // Rate limit: Maksimal 3 permintaan kirim OTP per 5 menit untuk mencegah spam email
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Terlalu banyak permintaan OTP. Silakan tunggu {$seconds} detik lagi.",
            ])->withInput();
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Alamat email tersebut belum terdaftar di sistem kami.',
            ])->withInput();
        }

        RateLimiter::hit($throttleKey, 300);

        // Generate 6-digit OTP kriptografis aman
        $otp = (string) random_int(100000, 999999);

        // Hapus OTP lama untuk email ini agar tidak menumpuk
        DB::table('password_reset_otps')->where('email', $email)->delete();

        // Simpan OTP dengan hashing Bcrypt demi keamanan data
        DB::table('password_reset_otps')->insert([
            'email' => $email,
            'otp' => Hash::make($otp),
            'expires_at' => Carbon::now()->addMinutes(5),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Kirim email OTP
        try {
            Mail::to($user->email)->send(new PasswordResetOtpMail($otp, $user->name));
        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'Gagal mengirim email OTP. Silakan coba beberapa saat lagi.',
            ])->withInput();
        }

        return redirect()->route('password.otp.form', ['email' => $email])
            ->with('status', 'Kode OTP 6-digit telah dikirimkan ke email Anda. Silakan periksa kotak masuk.');
    }

    /**
     * Langkah 2: Tampilkan formulir input kode OTP.
     */
    public function showOtpForm(Request $request): View|RedirectResponse
    {
        $email = strtolower(trim((string) $request->query('email', session('otp_email'))));

        if (! $email || ! User::whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return redirect()->route('password.request')->withErrors([
                'email' => 'Alamat email tidak terdaftar. Silakan masukkan email akun yang valid.',
            ]);
        }

        return view('auth.verify-otp', ['email' => $email]);
    }

    /**
     * Langkah 2 (POST): Verifikasi kode OTP yang diinputkan pengguna.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa 6 angka.',
        ]);

        $email = strtolower(trim($request->email));
        $otp = trim($request->otp);

        $throttleKey = 'verify-otp|' . $request->ip() . '|' . $email;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'otp' => "Terlalu banyak percobaan OTP salah. Tunggu {$seconds} detik lagi.",
            ])->withInput();
        }

        $record = DB::table('password_reset_otps')
            ->where('email', $email)
            ->first();

        if (! $record || Carbon::parse($record->expires_at)->isPast() || ! Hash::check($otp, $record->otp)) {
            RateLimiter::hit($throttleKey, 300);
            return back()->withErrors([
                'otp' => 'Kode OTP tidak valid atau sudah kadaluarsa (masa berlaku 5 menit).',
            ])->withInput();
        }

        RateLimiter::clear($throttleKey);

        // Buat token reset sekali pakai aman yang disimpan di session
        $resetSessionToken = Str::random(40);
        session([
            'password_reset_verified_email' => $email,
            'password_reset_session_token' => $resetSessionToken,
        ]);

        return redirect()->route('password.reset.form', ['token' => $resetSessionToken])
            ->with('status', 'Kode OTP berhasil diverifikasi. Silakan buat kata sandi baru Anda.');
    }

    /**
     * Langkah 3: Tampilkan halaman pembuatan kata sandi baru.
     */
    public function showResetForm(Request $request): View|RedirectResponse
    {
        $sessionToken = session('password_reset_session_token');
        $sessionEmail = session('password_reset_verified_email');
        $token = $request->query('token');

        if (! $sessionToken || ! $token || $sessionToken !== $token || ! $sessionEmail) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi pemulihan tidak sah atau telah berakhir. Silakan ulangi langkah pemulihan.']);
        }

        return view('auth.reset-password', [
            'email' => $sessionEmail,
            'token' => $token,
        ]);
    }

    /**
     * Langkah 3 (POST): Update kata sandi baru pengguna ke database.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $sessionToken = session('password_reset_session_token');
        $sessionEmail = session('password_reset_verified_email');

        if (! $sessionToken || ! $sessionEmail || $request->token !== $sessionToken) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi pemulihan telah kadaluarsa. Silakan ajukan ulang kode OTP.']);
        }

        $request->validate([
            'token' => ['required'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::where('email', $sessionEmail)->first();

        if ($user) {
            $user->password = Hash::make($request->password);
            $user->setRememberToken(Str::random(60));
            $user->save();

            // Hapus OTP setelah sukses digunakan
            DB::table('password_reset_otps')->where('email', $sessionEmail)->delete();
        }

        // Hapus token session
        session()->forget(['password_reset_verified_email', 'password_reset_session_token']);

        return redirect()->route('login')
            ->with('success', 'Kata sandi Anda berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }
}

