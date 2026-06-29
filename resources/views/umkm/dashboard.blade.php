@extends('layouts.dashboard')
@section('title', 'Dashboard UMKM')
@section('page-title', 'Dashboard UMKM')
@section('page-sub', 'Temukan bahan baku, ciptakan karya')
@section('sidebar-links') @include('partials.sidebar-umkm') @endsection
@section('sidebar-theme', 'sidebar-light')
@section('topbar-actions')
  <span class="badge text-bg-success">{{ $kpi['pengajuan_disetujui'] }} pengajuan disetujui</span>
  <a href="{{ route('umkm.katalog') }}" class="btn btn-forest btn-sm"><i class="bi bi-search me-1"></i>Cari Kain</a>
@endsection

@section('content')

{{-- Hero Selamat Datang --}}
<div class="hero-dash p-4 rounded-4 mb-4 text-white" style="background:linear-gradient(135deg,var(--terracotta),#9a4b2e);position:relative;overflow:hidden;">
  <div style="position:absolute;right:-20px;top:-20px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.08);"></div>
  <div style="position:absolute;right:40px;bottom:-30px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.06);"></div>
  <h2 class="fw-semibold mb-1">Halo, {{ $umkm->nama_umkm }}</h2>
  <p class="mb-3 opacity-75">Temukan bahan kain yang dapat membantu usaha Anda berkembang.</p>
  <div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('umkm.katalog') }}" class="btn btn-light btn-sm text-dark fw-semibold"><i class="bi bi-search me-1"></i>Cari Kain</a>
    <a href="{{ route('umkm.mitra') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-building me-1"></i>Cari Konveksi</a>
  </div>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="card kpi-card h-100">
      <i class="bi bi-bag-fill fs-4 text-forest"></i>
      <span class="stat-number d-block mt-2">{{ number_format($kpi['total_kain_kg']) }} Kg</span>
      <div class="label text-muted">Total Kain Diterima</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card kpi-card h-100">
      <i class="bi bi-people fs-4 text-forest"></i>
      <span class="stat-number d-block mt-2">{{ $kpi['mitra_konveksi'] }}</span>
      <div class="label text-muted">Mitra Konveksi</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card kpi-card h-100">
      <i class="bi bi-inbox fs-4 text-forest"></i>
      <span class="stat-number d-block mt-2">{{ $kpi['pengajuan_aktif'] }}</span>
      <div class="label text-muted">Pengajuan Aktif</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card kpi-card h-100">
      <i class="bi bi-palette fs-4 text-forest"></i>
      <span class="stat-number d-block mt-2">{{ $kpi['produk_dihasilkan'] }}</span>
      <div class="label text-muted">Produk Dihasilkan</div>
    </div>
  </div>
</div>

{{-- Progress bar kain diterima vs target --}}
<div class="card card-pad mb-4">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <div class="fw-semibold">Progres Kain Diterima Bulan Ini</div>
    <div class="small text-muted">{{ $kpi['kain_bulan_ini'] ?? 0 }} / {{ $kpi['target_bulanan'] ?? 50 }} Kg</div>
  </div>
  @php $pct = min(100, round((($kpi['kain_bulan_ini'] ?? 0) / ($kpi['target_bulanan'] ?? 50)) * 100)); @endphp
  <div class="progress" style="height:10px;border-radius:6px;">
    <div class="progress-bar" style="width:{{ $pct }}%;background:var(--forest);border-radius:6px;"></div>
  </div>
  <div class="small text-muted mt-1">{{ $pct }}% dari target bulanan</div>
</div>

{{-- Kain tersedia (ringkasan katalog) --}}
<div class="section-head"><h3 class="h5 mb-0">Kain Tersedia Untukmu</h3><a href="{{ route('umkm.katalog') }}" class="view-all">Lihat semua</a></div>
<div class="row g-3 mb-4">
  @forelse ($katalog as $kain)
  <div class="col-6 col-lg-3">
    <div class="card kain-card h-100">
      <button type="button" class="fav-btn" onclick="toggleFavorit(this, {{ $kain['id'] }})"><i class="bi bi-heart"></i></button>
      <div class="kain-swatch" style="background:{{ $kain['gradient'] }};">
        @if (!empty($kain['foto']))<img src="{{ asset('storage/'.$kain['foto']) }}" style="width:100%;height:100%;object-fit:cover;">@endif
      </div>
      <div class="kain-info">
        <h4 class="h6 mb-0">{{ $kain['nama_kain'] }}</h4>
        <div class="kain-meta mb-2">
          <span class="tag">{{ $kain['jenis'] }}</span>
          <span class="tag">{{ $kain['berat_kg'] }} Kg</span>
        </div>
        <div class="kain-loc mb-2">Dari {{ $kain['konveksi'] }}<br>{{ $kain['kota'] }}</div>
        <button class="btn btn-sm btn-forest w-100" data-bs-toggle="modal" data-bs-target="#ajukanDash{{ $kain['id'] }}">
          <i class="bi bi-send me-1"></i>Ajukan
        </button>
      </div>
    </div>
  </div>
  <div class="modal fade" id="ajukanDash{{ $kain['id'] }}" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
      <form action="{{ route('umkm.pengajuan.store') }}" method="POST">@csrf
        <div class="modal-header"><h5 class="modal-title">Ajukan {{ $kain['nama_kain'] }}</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <input type="hidden" name="kain_id" value="{{ $kain['id'] }}">
          <div class="mb-3"><label class="form-label">Jumlah (Kg, maks {{ $kain['berat_kg'] }})</label><input type="number" step="0.1" max="{{ $kain['berat_kg'] }}" name="jumlah_kg" class="form-control" required></div>
          <div class="mb-3"><label class="form-label">Rencana penggunaan</label><textarea name="pesan" class="form-control" rows="2" placeholder="Akan digunakan untuk..."></textarea></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-forest">Kirim Pengajuan</button></div>
      </form>
    </div></div>
  </div>
  @empty
  <p class="text-muted">Belum ada kain tersedia.</p>
  @endforelse
</div>

{{-- Status Pengajuan + Cerita Dampak --}}
<div class="row g-3">
  <div class="col-lg-6">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Status Pengajuan</h3><a href="{{ route('umkm.pengajuan.index') }}" class="view-all">Lihat semua</a></div>
      <div class="timeline">
        @forelse ($statusPengajuan as $row)
        <div class="t-item">
          <div class="t-date">{{ $row['tanggal'] }}</div>
          <div class="t-text">
            @if ($row['status'] === 'disetujui')
              <i class="bi bi-check-circle-fill text-success me-1"></i>
            @elseif ($row['status'] === 'ditolak')
              <i class="bi bi-x-circle-fill text-danger me-1"></i>
            @else
              <i class="bi bi-clock text-warning me-1"></i>
            @endif
            {{ $row['teks'] }}
          </div>
        </div>
        @empty
        <div class="text-center py-4">
          <div style="font-size:2rem;"><i class="bi bi-inbox"></i></div>
          <div class="small text-muted mt-1">Belum ada pengajuan.</div>
          <a href="{{ route('umkm.katalog') }}" class="btn btn-outline-success btn-sm mt-2">Mulai Ajukan Kain</a>
        </div>
        @endforelse
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card card-pad h-100">
      <div class="section-head"><h3 class="h5 mb-0">Bagikan Cerita Dampak</h3></div>
      <p class="text-muted small">Ceritakan bagaimana sisa kain berubah menjadi karya nyata.</p>
      <form action="{{ route('umkm.stories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        {{-- Upload box: input visible agar browser izinkan file picker --}}
        <div class="upload-box" id="uploadBoxDash" style="cursor:pointer;position:relative;text-align:center;"
             onclick="document.getElementById('fotoDash').click()">
          <img id="previewDash" src="" alt="" style="display:none;max-height:140px;border-radius:8px;margin-bottom:8px;object-fit:cover;">
          <div id="uploadPromptDash">
            <i class="bi bi-camera fs-4 d-block mb-1"></i>
            Klik untuk pilih foto produk
            <div class="small text-muted mt-1">Foto wajib diisi <span class="text-danger">*</span> &middot; JPG/PNG maks 4MB</div>
          </div>
          <div id="uploadNameDash" class="small text-forest mt-1" style="display:none;"></div>
        </div>
        <input type="file" id="fotoDash" name="foto" accept="image/jpeg,image/png,image/webp,image/gif"
               style="display:none" required
               onchange="previewFoto(this,'previewDash','uploadPromptDash','uploadNameDash')">
        <textarea name="cerita" class="form-control mt-3" placeholder="Tuliskan cerita pemanfaatan kain Anda..." rows="3" required></textarea>
        <button type="submit" class="btn btn-terra w-100 mt-3">Kirim Cerita Dampak</button>
      </form>
    </div>
  </div>
</div>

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
  } catch(e) {}
}

function previewFoto(input, previewId, promptId, nameId) {
  const file = input.files[0];
  if (!file) return;

  // Validasi ukuran di sisi klien
  if (file.size > 4 * 1024 * 1024) {
    alert('Ukuran foto melebihi 4MB. Pilih foto yang lebih kecil.');
    input.value = '';
    return;
  }

  const reader = new FileReader();
  reader.onload = function(e) {
    const preview = document.getElementById(previewId);
    const prompt  = document.getElementById(promptId);
    const nameEl  = document.getElementById(nameId);
    preview.src = e.target.result;
    preview.style.display = 'block';
    prompt.style.display  = 'none';
    nameEl.textContent    = '✓ ' + file.name;
    nameEl.style.display  = 'block';
  };
  reader.readAsDataURL(file);
}
</script>
@endsection
