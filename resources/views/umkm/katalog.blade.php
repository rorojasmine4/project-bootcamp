@extends('layouts.dashboard')
@section('title', 'Katalog Kain')
@section('page-title', 'Katalog Kain')
@section('page-sub', 'Jelajahi sisa kain dari konveksi mitra')
@section('sidebar-links') @include('partials.sidebar-umkm') @endsection
@section('sidebar-theme', 'sidebar-light')
@section('topbar-actions')
  {{-- Ganti tombol: Cari Konveksi --}}
  <a href="{{ route('umkm.mitra') }}" class="btn btn-outline-success btn-sm"><i class="bi bi-building me-1"></i>Cari Konveksi</a>
@endsection

@section('content')

{{-- Filter & Pencarian --}}
<form class="search-filter-bar" method="GET">
  <input type="text" name="cari" class="form-control search-input"
    placeholder="Cari kain (denim, katun, sifon...)" value="{{ request('cari') }}">
  <select name="kategori_kain_id" class="form-select filter-select">
    <option value="">Semua Jenis</option>
    @foreach ($kategori as $k)
      <option value="{{ $k->id }}" {{ request('kategori_kain_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
    @endforeach
  </select>
  <select name="kota" class="form-select filter-select">
    <option value="">Semua Lokasi</option>
    @foreach ($kotaList as $kota)
      <option value="{{ $kota }}" {{ request('kota') == $kota ? 'selected' : '' }}>{{ $kota }}</option>
    @endforeach
  </select>
  <select name="jumlah" class="form-select filter-select">
    <option value="">Semua Jumlah</option>
    <option value="terbanyak" {{ request('jumlah') == 'terbanyak' ? 'selected' : '' }}>Terbanyak (Kg)</option>
    <option value="tersedikit" {{ request('jumlah') == 'tersedikit' ? 'selected' : '' }}>Tersedikit (Kg)</option>
  </select>
  {{-- Ganti tombol: Cari Kain --}}
  <button class="btn btn-forest"><i class="bi bi-search me-1"></i>Cari Kain</button>
</form>

{{-- Filter favorit aktif --}}
@if (request('favorit'))
<div class="alert alert-success d-flex align-items-center gap-2 py-2 mb-3">
  <i class="bi bi-heart-fill text-danger"></i>
  Menampilkan kain favorit Anda.
  <a href="{{ route('umkm.katalog') }}" class="ms-auto small text-muted">Lihat semua</a>
</div>
@endif

<h3 class="h6 text-muted mb-3">
  {{ request('favorit') ? 'Kain Favorit' : 'Limbah Tersedia' }}
  @if ($kain->total() > 0)
    <span class="badge text-bg-secondary ms-1">{{ $kain->total() }}</span>
  @endif
</h3>

<div class="row g-3">
  @forelse ($kain as $k)
  <div class="col-md-3">
    <div class="card kain-card h-100">
      {{-- Tombol favorit --}}
      <button type="button" class="fav-btn {{ $k->isFavorit ?? false ? 'active' : '' }}"
        data-kain-id="{{ $k->id }}"
        onclick="toggleFavorit(this, {{ $k->id }})">
        <i class="bi {{ $k->isFavorit ?? false ? 'bi-heart-fill text-danger' : 'bi-heart' }}"></i>
      </button>
      <div class="kain-swatch" style="background:linear-gradient(135deg,#D97757,#A5D6A7);">
        @if ($k->foto)
          <img src="{{ asset('storage/'.$k->foto) }}" style="width:100%;height:100%;object-fit:cover;">
        @endif
      </div>
      <div class="kain-info">
        <h4 class="h6 mb-0">{{ $k->nama_kain }}</h4>
        <div class="kain-meta mb-2">
          <span class="tag">{{ $k->kategori->nama_kategori ?? '-' }}</span>
          <span class="tag">{{ $k->berat_kg }} Kg</span>
        </div>
        <div class="kain-loc mb-2">Dari {{ $k->konveksi->nama_perusahaan ?? '-' }}<br>{{ $k->konveksi->kota ?? '' }}</div>
        <button class="btn btn-sm btn-forest w-100" data-bs-toggle="modal" data-bs-target="#ajukan{{ $k->id }}">
          <i class="bi bi-send me-1"></i>Ajukan Pengambilan
        </button>
      </div>
    </div>
  </div>

  {{-- Modal pengajuan --}}
  <div class="modal fade" id="ajukan{{ $k->id }}" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form action="{{ route('umkm.pengajuan.store') }}" method="POST">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">Ajukan {{ $k->nama_kain }}</h5>
            <button class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="kain_id" value="{{ $k->id }}">
            <div class="mb-3">
              <label class="form-label">Jumlah (Kg, maks {{ $k->berat_kg }})</label>
              <input type="number" step="0.1" max="{{ $k->berat_kg }}" name="jumlah_kg" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Rencana penggunaan <span class="text-muted small">(semakin detail, makin mudah disetujui)</span></label>
              <textarea name="pesan" class="form-control" rows="3" placeholder="Contoh: akan digunakan untuk membuat 20 tas jinjing model tote bag..."></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button class="btn btn-forest">Kirim Pengajuan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @empty
  <div class="col-12">
    <div class="card card-pad text-center py-5">
      <div style="font-size:2.5rem;"><i class="bi bi-search"></i></div>
      <div class="fw-semibold mt-2">
        {{ request('favorit') ? 'Belum ada kain favorit' : 'Tidak ada kain yang cocok' }}
      </div>
      <div class="text-muted small mt-1">
        {{ request('favorit') ? 'Tandai hati pada kain yang Anda sukai di katalog.' : 'Coba ubah filter pencarian Anda.' }}
      </div>
      @if (request('favorit'))
        <a href="{{ route('umkm.katalog') }}" class="btn btn-outline-success btn-sm mt-3">Lihat Semua Kain</a>
      @endif
    </div>
  </div>
  @endforelse
</div>

{{ $kain->links() }}

<script>
async function toggleFavorit(btn, kainId) {
  const icon = btn.querySelector('i');
  const isFav = icon.classList.contains('bi-heart-fill');
  try {
    await fetch(`/umkm/favorit/${kainId}`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Content-Type': 'application/json' },
      body: JSON.stringify({ aktif: !isFav })
    });
    icon.classList.toggle('bi-heart-fill', !isFav);
    icon.classList.toggle('bi-heart', isFav);
    icon.classList.toggle('text-danger', !isFav);
  } catch(e) { console.error(e); }
}
</script>
@endsection
