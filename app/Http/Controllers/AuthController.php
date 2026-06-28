<?php

namespace App\Http\Controllers;

use App\Models\Konveksi;
use App\Models\Role;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        return view('auth.login');
    }

    public function showRegister(Request $request)
    {
        $role = $request->query('role', 'umkm'); // 'konveksi' atau 'umkm'
        if (! in_array($role, ['konveksi', 'umkm'], true)) {
            $role = 'umkm';
        }

        return view('auth.register', compact('role'));
    }

    /**
     * Proses login. Mencocokkan email & password ke tabel users,
     * lalu mengarahkan ke dashboard sesuai role pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Cek apakah email terdaftar terlebih dahulu
        $user = User::where('email', $credentials['email'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'Email yang Anda masukkan tidak terdaftar.',
            ]);
        }

        // Email ada tapi password salah
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'password' => 'Kata sandi yang Anda masukkan salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->to($this->homeFor($request->user()));
    }

    /**
     * Proses registrasi. Membuat baris users + konveksi/umkm sekaligus
     * sesuai peran yang dipilih, lalu login otomatis.
     */
    public function register(Request $request)
    {
        $role = $request->input('role', 'umkm');
        if (! in_array($role, ['konveksi', 'umkm'], true)) {
            $role = 'umkm';
        }

        $data = $request->validate([
            'nama'     => ['required', 'string', 'max:150'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8'],
            'role'     => ['required', Rule::in(['konveksi', 'umkm'])],
        ]);

        $roleModel = Role::where('name', $role)->first();

        if (! $roleModel) {
            return back()->withErrors([
                'email' => 'Peran tidak ditemukan, silakan hubungi admin.',
            ])->withInput();
        }

        $user = User::create([
            'role_id'  => $roleModel->id,
            'name'     => $data['nama'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if ($role === 'konveksi') {
            Konveksi::create([
                'user_id'         => $user->id,
                'nama_perusahaan' => $data['nama'],
                'status_verifikasi' => 'menunggu',
            ]);
        } else {
            Umkm::create([
                'user_id'   => $user->id,
                'nama_umkm' => $data['nama'],
                'status_verifikasi' => 'menunggu',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->to($this->homeFor($user))
            ->with('status', 'Akun berhasil dibuat! Selamat bergabung di ReKain.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Tentukan URL dashboard berdasarkan role user yang sedang login.
     */
    public function homeFor(User $user): string
    {
        return match ($user->role?->name) {
            'admin'    => route('admin.dashboard'),
            'konveksi' => route('konveksi.dashboard'),
            'umkm'     => route('umkm.dashboard'),
            default    => route('home'),
        };
    }
}
