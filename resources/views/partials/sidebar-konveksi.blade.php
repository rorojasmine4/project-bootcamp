<a href="{{ route('konveksi.dashboard') }}" class="nav-link {{ request()->routeIs('konveksi.dashboard') ? 'active' : '' }}"><i class="bi bi-house-door me-2"></i>Beranda</a>
<a href="{{ route('konveksi.kain.index') }}" class="nav-link {{ request()->routeIs('konveksi.kain.*') ? 'active' : '' }}"><i class="bi bi-bag me-2"></i>Katalog Sisa Kain</a>
<a href="{{ route('konveksi.pengajuan.index') }}" class="nav-link {{ request()->routeIs('konveksi.pengajuan.*') ? 'active' : '' }}"><i class="bi bi-inbox me-2"></i>Pengajuan Masuk</a>
<a href="{{ route('konveksi.penyaluran.index') }}" class="nav-link {{ request()->routeIs('konveksi.penyaluran.*') ? 'active' : '' }}"><i class="bi bi-recycle me-2"></i>Riwayat Penyaluran</a>
<a href="{{ route('konveksi.leaderboard') }}" class="nav-link {{ request()->routeIs('konveksi.leaderboard') ? 'active' : '' }}"><i class="bi bi-trophy me-2"></i>Leaderboard</a>
<a href="{{ route('konveksi.profil') }}" class="nav-link {{ request()->routeIs('konveksi.profil') ? 'active' : '' }}"><i class="bi bi-gear me-2"></i>Profil Konveksi</a>

<form action="{{ route('logout') }}" method="POST" id="logoutFormKonveksi" class="m-0 p-0">
    @csrf
    <button type="button" class="nav-link w-100 text-start border-0 bg-transparent d-flex align-items-center"
            onclick="confirmLogout('logoutFormKonveksi')">
        <i class="bi bi-box-arrow-right me-2"></i>Keluar
    </button>
</form>
