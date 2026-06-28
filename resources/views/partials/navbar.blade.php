<nav class="navbar navbar-expand-lg sticky-top" style="background:var(--paper);border-bottom:1px solid var(--hairline);">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}" style="line-height:0;padding:0;overflow:visible;"><img src="{{ asset('logo_rekain.png') }}" alt="ReKain" style="height:100px;width:auto;object-fit:contain;display:block;"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav mx-auto gap-lg-3 text-start">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('cerita-dampak') ? 'active' : '' }}" href="{{ route('cerita-dampak') }}">Cerita Dampak</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2 pb-2 pb-lg-0">
        @auth
          <a href="{{ route(auth()->user()->role->name . '.dashboard') }}" class="btn btn-outline-success btn-sm">Dashboard</a>
          <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf
            <button class="btn btn-forest btn-sm">Keluar</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm">Masuk</a>
          <a href="{{ route('register') }}" class="btn btn-forest btn-sm">Daftar</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
