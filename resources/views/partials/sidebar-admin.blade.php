<a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
<a href="{{ route('admin.limbah.index') }}" class="nav-link {{ request()->routeIs('admin.limbah.*') ? 'active' : '' }}"><i class="bi bi-box-seam me-2"></i>Data Limbah</a>
<a href="{{ route('admin.konveksi.index') }}" class="nav-link {{ request()->routeIs('admin.konveksi.*') ? 'active' : '' }}"><i class="bi bi-building me-2"></i>Konveksi</a>
<a href="{{ route('admin.umkm.index') }}" class="nav-link {{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}"><i class="bi bi-shop me-2"></i>UMKM</a>
<a href="{{ route('admin.penyaluran.index') }}" class="nav-link {{ request()->routeIs('admin.penyaluran.*') ? 'active' : '' }}"><i class="bi bi-recycle me-2"></i>Penyaluran</a>
<a href="{{ route('admin.stories.index') }}" class="nav-link {{ request()->routeIs('admin.stories.*') ? 'active' : '' }}"><i class="bi bi-images me-2"></i>Cerita Dampak</a>
<a href="{{ route('admin.pesan-kontak.index') }}" class="nav-link {{ request()->routeIs('admin.pesan-kontak.*') ? 'active' : '' }}"><i class="bi bi-envelope me-2"></i>Pesan Kontak</a>
<a href="{{ route('admin.laporan') }}" class="nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}"><i class="bi bi-bar-chart me-2"></i>Laporan</a>
<a href="{{ route('admin.pengaturan') }}" class="nav-link {{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}"><i class="bi bi-sliders me-2"></i>Pengaturan</a>

<form action="{{ route('logout') }}" method="POST" id="logoutFormAdmin" class="m-0 p-0">
    @csrf
    <button type="button" class="nav-link w-100 text-start border-0 bg-transparent d-flex align-items-center"
            onclick="confirmLogout('logoutFormAdmin')">
        <i class="bi bi-box-arrow-right me-2"></i>Keluar
    </button>
</form>
