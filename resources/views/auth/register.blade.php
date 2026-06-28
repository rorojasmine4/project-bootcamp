@extends('layouts.app')
@section('title', 'Daftar')
@section('body')
<div class="auth-shell">
    <div class="auth-card">
        <a href="{{ url('/') }}" class="navbar-brand d-flex justify-content-center mb-2"><img src="{{ asset('logo_rekain.png') }}" alt="ReKain" style="height:72px;width:auto;object-fit:contain;"></a>
        <h2 class="text-center fw-semibold">Mulai berkontribusi</h2>
        <p class="lede text-center text-muted">Pilih peran Anda untuk bergabung dalam ekosistem ekonomi sirkular tekstil.</p>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="role-toggle">
            <a href="{{ route('register', ['role' => 'konveksi']) }}" class="{{ $role === 'konveksi' ? 'active' : '' }}"><i class="bi bi-building me-1"></i>Konveksi</a>
            <a href="{{ route('register', ['role' => 'umkm']) }}" class="{{ $role === 'umkm' ? 'active' : '' }}"><i class="bi bi-shop me-1"></i>UMKM</a>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">
            <div class="mb-3">
                <label class="form-label fw-semibold" for="nama">{{ $role === 'konveksi' ? 'Nama Perusahaan' : 'Nama UMKM' }}</label>
                <input type="text" id="nama" name="nama" class="form-control" placeholder="{{ $role === 'konveksi' ? 'PT Maju Textile' : 'UMKM Kreativa' }}" value="{{ old('nama') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="email">Alamat Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@perusahaan.com" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="password">Kata Sandi</label>
                <div class="input-group">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" tabindex="-1">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-terra w-100">Daftar sebagai {{ $role === 'konveksi' ? 'Konveksi' : 'UMKM' }}</button>
        </form>

        {{-- Masuk dulu, baru Daftar --}}
        <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}" class="text-forest fw-semibold">Masuk di sini</a></p>
    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const pw = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        pw.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
});
</script>
@endsection
