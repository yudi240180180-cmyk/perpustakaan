<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Anggota; // Pastikan Model Anggota sudah di-import di sini
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi semua data input dari form register baru
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'jenis_kelamin' => ['required', 'string'],
            'no_telepon'    => [
                'required',
                'string',
                'digits_between:1,20',  // Hanya angka, minimal 1 digit, maksimal 20 digit
                'regex:/^[0-9]+$/',      // Memastikan hanya mengandung angka
            ],
            'alamat'        => [
                'required',
                'string',
                'regex:/[a-zA-Z]/',  // Harus mengandung minimal satu huruf
            ],
            'password'      => [
                'required',
                'confirmed',
                'min:8',
                'regex:/^(?=.*[a-zA-Z])(?=.*\d).+$/',  // Minimal harus ada huruf dan angka
            ],
        ], [
            'no_telepon.digits_between' => 'Nomor telepon harus berupa angka dengan panjang 1-20 digit.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka.',
            'alamat.regex' => 'Alamat harus mengandung minimal satu huruf, tidak boleh hanya angka.',
            'password.regex' => 'Password harus mengandung minimal satu huruf dan satu angka.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai dengan password yang Anda masukkan.',
        ]);

        // 2. Simpan data Akun ke tabel users
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'anggota',
        ]);

        // 3. Otomatis simpan data identitas ke tabel anggota menggunakan ID user yang baru terbentuk
        Anggota::create([
            'id_anggota'    => $user->id,          // Menyinkronkan id_anggota dengan id pada users
            'nama_anggota'  => $validated['name'],     // Pastikan kolom ini di database bernama 'nama_anggota' (atau sesuaikan dengan database Anda)
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'alamat'        => $validated['alamat'],
            'no_telepon'    => $validated['no_telepon'],
            'email'         => $validated['email'],
            'status'        => 'pending',          // Menandakan akun baru harus disetujui admin terlebih dahulu
        ]);

        event(new Registered($user));

        // Mengarahkan ke halaman login dengan pesan sukses (tanpa auto-login)
        return redirect()->to('/login')->with('success', '✓ Berhasil register! Silakan login dengan akun Anda.');
    }
}