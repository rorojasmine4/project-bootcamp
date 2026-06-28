@extends('layouts.dashboard')
@section('title', 'Laporan')
@section('page-title', 'Laporan Ekosistem')
@section('page-sub', 'Periode '.$laporan['periode'])
@section('sidebar-links') @include('partials.sidebar-admin') @endsection
@section('topbar-actions')
    <a href="{{ route('admin.laporan.export') }}" class="btn btn-forest btn-sm"><i class="bi bi-file-earmark-excel"></i> Export ke Excel</a>
@endsection

@section('content')

{{-- KPI Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-building fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $laporan['total_konveksi'] }}</span><div class="label text-muted">Total Konveksi</div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-shop fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $laporan['total_umkm'] }}</span><div class="label text-muted">Total UMKM</div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-recycle fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ number_format($laporan['total_kain_kg']) }} Kg</span><div class="label text-muted">Kain Tersalurkan</div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-arrow-left-right fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $laporan['total_penyaluran'] }}</span><div class="label text-muted">Total Penyaluran</div></div></div>
</div>

<div class="row g-3 mb-4">
    {{-- Tren Bulanan --}}
    <div class="col-lg-7">
        <div class="card card-pad">
            <div class="section-head"><h3 class="h5 mb-0">Tren Penyaluran per Bulan</h3></div>
            <div class="table-responsive"><table class="table">
                <thead><tr><th>Bulan</th><th>Jumlah Transaksi</th><th>Total (Kg)</th></tr></thead>
                <tbody>
                @forelse ($bulanan as $b)
                    <tr>
                        <td>{{ $b->bulan }}</td>
                        <td>{{ $b->jumlah_transaksi ?? '-' }}</td>
                        <td>{{ number_format($b->total) }} Kg</td>
                    </tr>
                @empty<tr><td colspan="3" class="text-muted text-center py-3">Belum ada data.</td></tr>@endforelse
                </tbody>
            </table></div>
        </div>
    </div>
    {{-- Top Konveksi --}}
    <div class="col-lg-5">
        <div class="card card-pad">
            <div class="section-head"><h3 class="h5 mb-0">Top 5 Konveksi</h3></div>
            @foreach ($topKonveksi as $i => $k)
            <div class="leader-item">
                <div class="leader-rank">{{ $i+1 }}</div>
                <div class="flex-grow-1 leader-name">{{ $k->nama_perusahaan }}</div>
                <div class="leader-val">{{ number_format($k->impact_score) }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Detail Transaksi Penyaluran --}}
<div class="card card-pad">
    <div class="section-head">
        <h3 class="h5 mb-0">Detail Transaksi Penyaluran</h3>
        <a href="{{ route('admin.laporan.export') }}" class="view-all"><i class="bi bi-download me-1"></i>Export</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Konveksi</th>
                    <th>UMKM</th>
                    <th>Jenis Kain</th>
                    <th class="text-end">Berat (Kg)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($penyaluranDetail ?? [] as $p)
                <tr>
                    <td><code class="small">{{ $p->kode_penyaluran }}</code></td>
                    <td class="small text-muted">{{ $p->created_at->format('d M Y') }}</td>
                    <td>{{ $p->konveksi->nama_perusahaan ?? '-' }}</td>
                    <td>{{ $p->umkm->nama_umkm ?? '-' }}</td>
                    <td class="small">{{ $p->kain->nama_kain ?? '-' }}</td>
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
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if (isset($penyaluranDetail))
        {{ $penyaluranDetail->links() }}
    @endif
</div>
@endsection
