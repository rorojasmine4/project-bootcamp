@extends('layouts.dashboard')
@section('title', 'Penyaluran')
@section('page-title', 'Data Penyaluran')
@section('page-sub', 'Semua transaksi penyaluran sisa kain')
@section('sidebar-links') @include('partials.sidebar-admin') @endsection

@section('content')
<div class="card card-pad">
    <div class="section-head">
        <h3 class="h5 mb-0">Daftar Penyaluran</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Konveksi</th>
                    <th>UMKM</th>
                    <th class="text-end">Berat (Kg)</th>
                    <th>Status</th>
                    {{-- Kolom "Aksi / Lihat Detail" dihapus --}}
                </tr>
            </thead>
            <tbody>
            @forelse ($penyaluran as $p)
                <tr>
                    <td><code class="small">{{ $p->kode_penyaluran }}</code></td>
                    <td class="small text-muted">{{ $p->created_at->format('d M Y') }}</td>
                    <td>{{ $p->konveksi->nama_perusahaan ?? '-' }}</td>
                    <td>{{ $p->umkm->nama_umkm ?? '-' }}</td>
                    <td class="text-end fw-semibold">{{ number_format($p->jumlah_kg, 1) }}</td>
                    <td>
                        @if ($p->status === 'selesai')
                            <span class="badge text-bg-success">Selesai</span>
                        @elseif ($p->status === 'diproses')
                            <span class="badge text-bg-warning">Diproses</span>
                        @else
                            <span class="badge text-bg-secondary">{{ ucfirst($p->status) }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data penyaluran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $penyaluran->links() }}
</div>
@endsection
