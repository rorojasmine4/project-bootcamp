@extends('layouts.app')
@section('title', 'Masuk')
@section('body')
<div class="auth-shell">
    <div class="auth-card">
        <a href="{{ url('/') }}" class="navbar-brand d-flex justify-content-center mb-2"><img src="{{ asset('logo_rekain.png') }}" alt="ReKain" style="height:72px;width:auto;object-fit:contain;"></a>
        <h2 class="text-center fw-semibold">Selamat datang kembali</h2>
        <p class="lede text-center text-muted">Masuk untuk melanjutkan kontribusi Anda pada ekonomi sirkular tekstil.</p>

        @if (session('status'))
            <div class="alert alert-success"><i class="bi bi-check-circle me-1"></i>{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold" for="email">Alamat Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@perusahaan.com" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="password">Kata Sandi</label>
                <div class="input-group">
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" tabindex="-1">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-forest w-100">Masuk</button>
        </form>

        {{-- Masuk dulu, baru Daftar --}}
        <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}" class="text-forest fw-semibold">Daftar sekarang</a></p>
        <p class="text-center small text-muted mt-2">Demo: admin@rekain.id / konveksi1@rekain.id / umkm1@rekain.id — password: <code>password</code></p>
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
