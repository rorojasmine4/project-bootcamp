@extends('layouts.dashboard')
@section('title', 'Riwayat Penyaluran')
@section('page-title', 'Riwayat Penyaluran')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')

@section('content')
<div class="card card-pad">
    <div class="table-responsive">
        <table class="table-rekain">
            <thead>
                <tr>
                    <th>ID Penyaluran</th>
                    <th>UMKM</th>
                    <th>Limbah</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($penyaluran as $row)
                <tr class="row-link" onclick="window.location='{{ route('konveksi.penyaluran.show', $row) }}'">
                    <td class="mono-id">{{ $row->kode }}</td>
                    <td>{{ $row->umkm->nama_umkm ?? '-' }}</td>
                    <td>{{ $row->kain->nama_kain ?? '-' }}</td>
                    <td>{{ number_format($row->berat_kg, 1) }} Kg</td>
                    <td><span class="status-pill {{ str_replace('_','-',$row->status) }}">{{ $row->status_label }}</span></td>
                    <td class="text-muted">{{ optional($row->tanggal_penyaluran)->translatedFormat('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat penyaluran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $penyaluran->links() }}</div>
</div>
@endsection
