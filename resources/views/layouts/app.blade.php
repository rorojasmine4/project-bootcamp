<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'ReKain') — Dari Sisa Menjadi Karya</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,440..650&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
</head>
<body>
@yield('body')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmLogout(formId) {
    Swal.fire({
        title: '<i class="bi bi-hand-index me-1"></i>Sampai jumpa!',
        html: true,
        text: 'Yakin ingin keluar dari ReKain?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#2E7D32',
        cancelButtonColor: '#e5e7eb',
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: '<span style="color:#374151">Batal</span>',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId || 'logoutForm').submit();
        }
    });
}
</script>
<script>
(function () {
    const stored = localStorage.getItem('rekain-theme');
    const theme = stored || 'light';
    document.documentElement.setAttribute('data-bs-theme', theme);
})();
function toggleTheme() {
    const html = document.documentElement;
    const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-bs-theme', next);
    localStorage.setItem('rekain-theme', next);
    document.querySelectorAll('.theme-icon').forEach(function (el) {
        el.className = 'theme-icon bi ' + (next === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
    });
}
document.addEventListener('DOMContentLoaded', function () {
    const t = document.documentElement.getAttribute('data-bs-theme');
    document.querySelectorAll('.theme-icon').forEach(function (el) {
        el.className = 'theme-icon bi ' + (t === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
    });
});
</script>
@stack('scripts')
</body>
</html>
