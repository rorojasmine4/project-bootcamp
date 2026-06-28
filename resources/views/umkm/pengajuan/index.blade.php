@extends('layouts.dashboard')
@section('title', 'Pengajuan Saya')
@section('page-title', 'Pengajuan Saya')
@section('sidebar-links') @include('partials.sidebar-umkm') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="card card-pad">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kain</th><th>Konveksi</th><th>Jumlah</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody>
            @forelse ($pengajuan as $p)
                <tr>
                    <td>{{ $p->kain->nama_kain ?? '-' }}</td>
                    <td>{{ $p->kain->konveksi->nama_perusahaan ?? '-' }}</td>
                    <td>{{ $p->jumlah_kg }} Kg</td>
                    <td>
                        @if ($p->status === 'menunggu')<span class="badge text-bg-warning">Menunggu</span>
                        @elseif ($p->status === 'disetujui')<span class="badge text-bg-success">Disetujui</span>
                        @else<span class="badge text-bg-danger">Ditolak</span>@endif
                    </td>
                    <td>{{ $p->created_at->translatedFormat('d F Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Anda belum mengajukan kain apapun. <a href="{{ route('umkm.katalog') }}">Jelajahi katalog</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pengajuan->links() }}
</div>
@endsection
