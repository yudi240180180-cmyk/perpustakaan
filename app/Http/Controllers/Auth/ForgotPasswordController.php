<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /**
     * Display the forgot password view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming forgot password request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak terdaftar dalam sistem.',
        ]);

        // Delete existing tokens for this email
        PasswordResetToken::forEmail($request->email)->delete();

        // Generate new token
        $token = Str::random(60);

        // Save token to database
        PasswordResetToken::create([
            'email' => $request->email,
            'token' => $token,
            'created_at' => now(),
        ]);

        // Send email with reset token
        try {
            Mail::send('emails.reset-password', ['token' => $token, 'email' => $request->email], function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('🔐 Reset Password - PerpusKu Perpustakaan Digital');
            });

            return back()->with('status', '✅ Instruksi reset password telah dikirim ke email Anda! Silakan cek email (juga cek folder spam). Kode reset berlaku selama 1 jam.');
        } catch (\Exception $e) {
            // Jika email gagal, tetap tampilkan kode (fallback)
            return back()->with('status', '⚠️ Email gagal dikirim, namun token sudah dibuat. Kode reset: ' . substr($token, 0, 10) . '... (Hubungi admin jika ada masalah)');
        }
    }

    /**
     * Show the reset password form.
     */
    public function reset(Request $request, $token = null): View
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Handle password reset.
     */
    public function update(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'token' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/^(?=.*[a-zA-Z])(?=.*\d).+$/',
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email tidak terdaftar dalam sistem.',
            'token.required' => 'Token reset password wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.regex' => 'Password harus mengandung minimal satu huruf dan satu angka.',
        ]);

        // Check if token is valid
        $resetToken = PasswordResetToken::valid()
            ->forEmail($request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetToken) {
            return back()
                ->withInput()
                ->with('error', '❌ Token reset password tidak valid atau sudah kadaluarsa.');
        }

        // Find user and update password
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->withInput()
                ->with('error', '❌ User tidak ditemukan.');
        }

        // Update password
        $user->update([
            'password' => bcrypt($request->password),
        ]);

        // Delete token after use
        $resetToken->delete();

        return redirect()->route('login')->with('status', '✅ Password berhasil direset! Silakan login dengan password baru Anda.');
    }
}
