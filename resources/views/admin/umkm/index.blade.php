@extends('layouts.dashboard')
@section('title', 'UMKM')
@section('page-title', 'Manajemen UMKM')
@section('sidebar-links') @include('partials.sidebar-admin') @endsection

@section('content')
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-8"><input class="form-control" name="cari" placeholder="Cari nama UMKM..." value="{{ request('cari') }}"></div>
    <div class="col-md-3">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <option value="menunggu" {{ request('status')=='menunggu'?'selected':'' }}>Menunggu</option>
            <option value="terverifikasi" {{ request('status')=='terverifikasi'?'selected':'' }}>Terverifikasi</option>
            <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
        </select>
    </div>
    <div class="col-md-1"><button class="btn btn-forest w-100"><i class="bi bi-search"></i></button></div>
</form>
<div class="card card-pad">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>UMKM</th><th>Kategori</th><th>Kota</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($umkm as $u)
                <tr>
                    <td>{{ $u->nama_umkm }}<div class="text-muted small">{{ $u->user->email ?? '-' }}</div></td>
                    <td>{{ $u->kategori_usaha }}</td>
                    <td>{{ $u->kota }}</td>
                    <td>
                        @if ($u->status_verifikasi === 'terverifikasi')<span class="badge text-bg-success">Terverifikasi</span>
                        @elseif ($u->status_verifikasi === 'menunggu')<span class="badge text-bg-warning">Menunggu</span>
                        @else<span class="badge text-bg-danger">Ditolak</span>@endif
                    </td>
                    <td class="text-end">
                        @if ($u->status_verifikasi !== 'terverifikasi')
                        <form action="{{ route('admin.umkm.verify', $u) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-forest"><i class="bi bi-check-lg"></i></button></form>
                        @endif
                        @if ($u->status_verifikasi !== 'ditolak')
                        <form action="{{ route('admin.umkm.reject', $u) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada UMKM terdaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $umkm->links() }}
</div>
@endsection
