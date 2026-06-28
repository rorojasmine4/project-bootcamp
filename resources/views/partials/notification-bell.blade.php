@php
    $unreadCount = auth()->user()->notifications()->where('dibaca', false)->count();
    $latestNotif = auth()->user()->notifications()->latest()->take(5)->get();
@endphp
<div class="dropdown">
    <button class="theme-toggle position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi">
        <i class="bi bi-bell"></i>
        @if ($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
        @endif
    </button>
    <div class="dropdown-menu dropdown-menu-end p-0" style="width:320px;">
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
            <span class="fw-semibold small">Notifikasi</span>
            @if ($unreadCount > 0)
            <form action="{{ route('notifikasi.baca-semua') }}" method="POST">@csrf
                <button class="btn btn-link btn-sm p-0 small">Tandai semua dibaca</button>
            </form>
            @endif
        </div>
        <div style="max-height:320px;overflow-y:auto;">
            @forelse ($latestNotif as $n)
            <div class="px-3 py-2 border-bottom small {{ $n->dibaca ? '' : 'bg-forest-tint' }}">
                <div class="fw-semibold">{{ $n->judul }}</div>
                <div class="text-muted">{{ \Illuminate\Support\Str::limit($n->pesan, 80) }}</div>
                <div class="text-muted" style="font-size:.72rem;">{{ $n->created_at->diffForHumans() }}</div>
            </div>
            @empty
            <div class="px-3 py-4 text-center text-muted small">Belum ada notifikasi.</div>
            @endforelse
        </div>
        <a href="{{ route('notifikasi.index') }}" class="d-block text-center py-2 small border-top text-forest fw-semibold text-decoration-none">Lihat semua</a>
    </div>
</div>
