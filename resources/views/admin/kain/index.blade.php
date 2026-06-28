@extends('layouts.dashboard')
@section('title', 'Data Limbah')
@section('page-title', 'Data Limbah')
@section('page-sub', 'Pantauan seluruh sisa kain dari semua konveksi mitra')
@section('sidebar-links') @include('partials.sidebar-admin') @endsection

@section('content')

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-stack fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $ringkasan['total'] }}</span><div class="label text-muted">Total Item Limbah</div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-check-circle fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $ringkasan['tersedia'] }}</span><div class="label text-muted">Tersedia</div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-hourglass-split fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $ringkasan['diajukan'] }}</span><div class="label text-muted">Sedang Diajukan</div></div></div>
    <div class="col-6 col-lg-3"><div class="card kpi-card h-100"><i class="bi bi-recycle fs-4 text-forest"></i><span class="stat-number d-block mt-2">{{ $ringkasan['tersalurkan'] }}</span><div class="label text-muted">Tersalurkan</div></div></div>
</div>

<form class="search-filter-bar" method="GET">
    <input type="text" name="cari" class="form-control search-input" placeholder="Cari nama kain..." value="{{ request('cari') }}">
    <select name="kategori_kain_id" class="form-select filter-select">
        <option value="">Semua Kategori</option>
        @foreach ($kategori as $k)
            <option value="{{ $k->id }}" {{ request('kategori_kain_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
        @endforeach
    </select>
    <select name="status" class="form-select filter-select">
        <option value="">Semua Status</option>
        <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
        <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
        <option value="tersalurkan" {{ request('status') == 'tersalurkan' ? 'selected' : '' }}>Tersalurkan</option>
    </select>
    <button class="btn btn-forest"><i class="bi bi-funnel"></i> Filter</button>
</form>

<div class="card card-pad">
    <div class="table-responsive">
        <table class="table-rekain">
            <thead>
                <tr>
                    <th>Nama Kain</th>
                    <th>Konveksi</th>
                    <th>Kategori</th>
                    <th>Berat</th>
                    <th>Status</th>
                    <th>Diunggah</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($kain as $k)
                <tr>
                    <td><span class="fw-semibold">{{ $k->nama_kain }}</span><div class="kain-loc">{{ $k->warna }}</div></td>
                    <td>{{ $k->konveksi->nama_perusahaan ?? '-' }}</td>
                    <td>{{ $k->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ number_format($k->berat_kg, 1) }} Kg</td>
                    <td><span class="status-pill {{ $k->status }}">{{ ucfirst($k->status) }}</span></td>
                    <td class="text-muted">{{ $k->created_at->translatedFormat('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data limbah yang cocok dengan filter.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $kain->links() }}</div>
</div>

@endsection
