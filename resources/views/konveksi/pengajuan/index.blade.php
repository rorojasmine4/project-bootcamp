@extends('layouts.dashboard')
@section('title', 'Pengajuan Masuk')
@section('page-title', 'Pengajuan Masuk')
@section('page-sub', 'Tinjau permintaan kain dari UMKM')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="card card-pad">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>UMKM</th><th>Kain</th><th>Jumlah</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($pengajuan as $p)
                <tr>
                    <td>{{ $p->umkm->nama_umkm ?? '-' }}<div class="text-muted small">{{ $p->pesan }}</div></td>
                    <td>{{ $p->kain->nama_kain ?? '-' }}</td>
                    <td>{{ $p->jumlah_kg }} Kg</td>
                    <td>
                        @if ($p->status === 'menunggu')<span class="badge text-bg-warning">Menunggu</span>
                        @elseif ($p->status === 'disetujui')<span class="badge text-bg-success">Disetujui</span>
                        @else<span class="badge text-bg-danger">Ditolak</span>@endif
                    </td>
                    <td class="text-end">
                        @if ($p->status === 'menunggu')
                        <form action="{{ route('konveksi.pengajuan.approve', $p) }}" method="POST" class="d-inline">@csrf
                            <button class="btn btn-sm btn-forest"><i class="bi bi-check-lg"></i> Setujui</button>
                        </form>
                        <form action="{{ route('konveksi.pengajuan.reject', $p) }}" method="POST" class="d-inline">@csrf
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Tolak</button>
                        </form>
                        @else
                        <span class="text-muted small">Selesai diproses</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengajuan masuk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pengajuan->links() }}
</div>
@endsection
