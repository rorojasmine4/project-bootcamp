@extends('layouts.app')

@section('body')
{{-- Overlay untuk menutup sidebar di mobile --}}
<div class="rekain-sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<div class="d-flex">
    <aside class="rekain-sidebar @yield('sidebar-theme') d-none d-lg-flex flex-column"
           id="rekainSidebar"
           style="width:260px;flex-shrink:0;height:100vh;position:sticky;top:0;overflow-y:auto;">

        {{-- Logo: klik ke dashboard, BUKAN logout --}}
        <a href="{{ route(auth()->user()->role->name . '.dashboard') }}" class="navbar-brand text-white mb-4" style="flex-shrink:0;">
            <img src="{{ asset('logo_rekain.png') }}" alt="ReKain" style="height:60px;width:auto;object-fit:contain;filter:brightness(0) invert(1);">
        </a>

        {{-- Nav links --}}
        <nav class="nav flex-column gap-1" style="flex:1 0 auto;">
            @yield('sidebar-links')
        </nav>

        {{-- Spacer --}}
        <div style="flex-shrink:0;">
            {{-- Info user otomatis dari auth --}}
            <div class="small text-white-50 pt-3 border-top border-secondary-subtle mb-2 px-2">
                <div class="fw-semibold text-white">{{ auth()->user()->name }}</div>
                <div class="text-capitalize">{{ auth()->user()->role->name ?? '' }}</div>
            </div>
        </div>
    </aside>

    <div class="flex-grow-1" style="min-width:0;">
        <div class="rekain-topbar d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <button class="sidebar-toggle" onclick="openSidebar()" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="fw-bold">@yield('page-title', 'Dashboard')</div>
                    <div class="text-muted small">@yield('page-sub')</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @include('partials.notification-bell')
                @yield('topbar-actions')
            </div>
        </div>
        <div class="rekain-content">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
@push('scripts')
<script>
function openSidebar() {
  document.getElementById('rekainSidebar').classList.add('open');
  document.getElementById('sidebarOverlay').classList.add('show');
  document.body.style.overflow = 'hidden';
}
function closeSidebar() {
  document.getElementById('rekainSidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('show');
  document.body.style.overflow = '';
}
</script>
@endpush
@endsection
