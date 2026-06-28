<a href="{{ route('umkm.dashboard') }}" class="nav-link {{ request()->routeIs('umkm.dashboard') ? 'active' : '' }}"><i class="bi bi-house-door me-2"></i>Beranda</a>
<a href="{{ route('umkm.katalog') }}" class="nav-link {{ request()->routeIs('umkm.katalog') ? 'active' : '' }}"><i class="bi bi-bag me-2"></i>Katalog Kain</a>
<a href="{{ route('umkm.pengajuan.index') }}" class="nav-link {{ request()->routeIs('umkm.pengajuan.*') ? 'active' : '' }}"><i class="bi bi-inbox me-2"></i>Pengajuan Saya</a>
<a href="{{ route('umkm.mitra') }}" class="nav-link {{ request()->routeIs('umkm.mitra') ? 'active' : '' }}"><i class="bi bi-people me-2"></i>Mitra Konveksi</a>

@if (isset($favoritCount) && $favoritCount > 0)
<a href="{{ route('umkm.katalog', ['favorit' => 1]) }}" class="nav-link {{ request()->routeIs('umkm.katalog') && request('favorit') ? 'active' : '' }}">
    <i class="bi bi-heart-fill me-2 text-danger"></i>Favorit Saya
    <span class="badge text-bg-danger ms-1">{{ $favoritCount }}</span>
</a>
@else
<a href="{{ route('umkm.katalog', ['favorit' => 1]) }}" class="nav-link">
    <i class="bi bi-heart me-2"></i>Favorit Saya
</a>
@endif

<a href="{{ route('umkm.chat-ai') }}" class="nav-link {{ request()->routeIs('umkm.chat-ai') ? 'active' : '' }}">
    <i class="bi bi-robot me-2"></i>Chat AI
    <span class="badge text-bg-success ms-1 small">Baru</span>
</a>

<a href="{{ route('umkm.profil') }}" class="nav-link {{ request()->routeIs('umkm.profil') ? 'active' : '' }}"><i class="bi bi-gear me-2"></i>Profil UMKM</a>

<form action="{{ route('logout') }}" method="POST" id="logoutFormUmkm" class="m-0 p-0">
    @csrf
    <button type="button" class="nav-link w-100 text-start border-0 bg-transparent d-flex align-items-center"
            onclick="confirmLogout('logoutFormUmkm')">
        <i class="bi bi-box-arrow-right me-2"></i>Keluar
    </button>
</form>
