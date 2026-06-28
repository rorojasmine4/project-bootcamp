@extends('layouts.dashboard')
@section('title', 'Konveksi')
@section('page-title', 'Manajemen Konveksi')
@section('sidebar-links') @include('partials.sidebar-admin') @endsection

@section('content')
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-8"><input class="form-control" name="cari" placeholder="Cari nama perusahaan..." value="{{ request('cari') }}"></div>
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
            <thead><tr><th>Perusahaan</th><th>Kota</th><th>Skor</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($konveksi as $k)
                <tr>
                    <td>{{ $k->nama_perusahaan }}<div class="text-muted small">{{ $k->user->email ?? '-' }}</div></td>
                    <td>{{ $k->kota }}</td>
                    <td>{{ $k->sustainability_score }}/100 · {{ number_format($k->impact_score) }} pts</td>
                    <td>
                        @if ($k->status_verifikasi === 'terverifikasi')<span class="badge text-bg-success">Terverifikasi</span>
                        @elseif ($k->status_verifikasi === 'menunggu')<span class="badge text-bg-warning">Menunggu</span>
                        @else<span class="badge text-bg-danger">Ditolak</span>@endif
                    </td>
                    <td class="text-end">
                        @if ($k->status_verifikasi !== 'terverifikasi')
                        <form action="{{ route('admin.konveksi.verify', $k) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-forest"><i class="bi bi-check-lg"></i></button></form>
                        @endif
                        @if ($k->status_verifikasi !== 'ditolak')
                        <form action="{{ route('admin.konveksi.reject', $k) }}" method="POST" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada konveksi terdaftar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $konveksi->links() }}
</div>
@endsection
