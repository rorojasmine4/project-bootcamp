@extends('layouts.site')
@section('title', 'Beranda')

@section('content')

<!-- ============ HERO ============ -->
<section class="hero">
  <div class="hero-blob hero-blob-1"></div>
  <div class="hero-blob hero-blob-2"></div>
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow dot">Platform Ekonomi Sirkular Tekstil</span>
      <h1>Dari Sisa<br>Menjadi Karya</h1>
      <p class="lede">
        Menghubungkan konveksi dan UMKM untuk menciptakan nilai baru dari sisa kain
        yang masih layak digunakan — mengurangi limbah, menumbuhkan usaha kreatif.
      </p>
      <div class="hero-actions">
        <a href="{{ route('register', ['role' => 'konveksi']) }}" class="btn btn-primary">Salurkan Limbah</a>
        <a href="{{ route('register', ['role' => 'umkm']) }}" class="btn btn-accent">
          <i class="bi bi-search"></i> Cari Bahan Tekstil
        </a>
      </div>
      <div class="hero-stats-card" style="flex-wrap:nowrap;gap:20px;">
        <div class="hero-stat"><span class="hero-stat-ic"><i class="bi bi-flower1"></i></span><div><b>{{ number_format($impact['total_kain_kg']) }} Kg</b><small>Kain tersalurkan</small></div></div>
        <div class="hero-stat"><span class="hero-stat-ic"><i class="bi bi-people"></i></span><div><b>{{ $impact['total_umkm'] }}</b><small>UMKM terbantu</small></div></div>
        <div class="hero-stat"><span class="hero-stat-ic"><i class="bi bi-building"></i></span><div><b>{{ $impact['total_konveksi'] }}</b><small>Konveksi aktif</small></div></div>
        <div class="hero-stat"><span class="hero-stat-ic"><i class="bi bi-bag-check"></i></span><div><b>{{ $impact['produk_dihasilkan'] }}+</b><small>Produk dihasilkan</small></div></div>
      </div>
      <svg class="hero-leaf" viewBox="0 0 120 160" xmlns="http://www.w3.org/2000/svg">
        <path d="M10 158 C8 120 14 80 36 50 C50 32 66 20 84 8" fill="none" stroke="#2E7D32" stroke-width="2.5" opacity=".55"/>
        <ellipse cx="34" cy="56" rx="17" ry="9" transform="rotate(-36 34 56)" fill="#2E7D32" opacity=".85"/>
        <ellipse cx="54" cy="36" rx="14" ry="7.5" transform="rotate(-40 54 36)" fill="#A5D6A7" opacity=".8"/>
        <ellipse cx="22" cy="92" rx="15" ry="8" transform="rotate(-30 22 92)" fill="#2E7D32" opacity=".7"/>
      </svg>
    </div>

    <!-- Alur vertikal kanan -->
    <div style="display:flex;flex-direction:column;align-items:center;gap:0;padding:10px 0;position:relative;">
      <svg style="position:absolute;inset:0;width:100%;height:100%;z-index:0;pointer-events:none;" viewBox="0 0 360 340" preserveAspectRatio="none">
        <path fill="none" stroke="#C9BFA6" stroke-width="1.6" stroke-dasharray="5 7" opacity=".8" d="M10 40 C 60 10, 90 70, 150 30 S 280 -10, 340 50"/>
      </svg>
      <!-- Step 1: Sisa Kain -->
      <div style="display:flex;flex-direction:column;align-items:center;text-align:center;z-index:1;">
        <div class="illus-card" style="padding:12px;width:200px;box-sizing:border-box;">
          <span class="illus-card-label" style="display:block;margin-bottom:8px;"><i class="bi bi-scissors me-1"></i>Sisa Kain</span>
          <div style="width:100%;height:110px;border-radius:8px;overflow:hidden;border:1px solid var(--hairline);">
            <img src="{{ asset('images/hero-kain-mentah.jpg') }}" alt="Sisa kain konveksi" style="width:100%;height:100%;object-fit:cover;display:block;">
          </div>
        </div>
      </div>
      <!-- Panah bawah -->
      <div style="display:flex;flex-direction:column;align-items:center;margin:4px 0;z-index:1;">
        <div style="width:2px;height:20px;background:#2E7D32;opacity:.5;"></div>
        <svg width="14" height="9" viewBox="0 0 14 9"><path d="M7 9 L0 0 L14 0 Z" fill="#2E7D32" opacity=".7"/></svg>
      </div>
      <!-- Step 2: ReKain -->
      <div style="z-index:1;">
        <div class="illus-card illus-card-brand" style="gap:10px;padding:12px 16px;width:200px;box-sizing:border-box;">
          <svg width="34" height="34" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" style="flex-shrink:0;">
            <circle cx="50" cy="50" r="46" fill="#f5f0e8" stroke="#ddd5c0" stroke-width="1.5"/>
            <path d="M 28 22 A 28 28 0 0 1 72 22" fill="none" stroke="#2E7D32" stroke-width="6.5" stroke-linecap="round"/>
            <polyline points="62,14 72,22 65,32" fill="none" stroke="#2E7D32" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M 72 78 A 28 28 0 0 1 28 78" fill="none" stroke="#B5762A" stroke-width="6.5" stroke-linecap="round"/>
            <polyline points="38,86 28,78 35,68" fill="none" stroke="#B5762A" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="50" cy="50" r="4.5" fill="#2E7D32"/>
          </svg>
          <div><div class="illus-card-label" style="font-size:1rem;">ReKain</div><div class="illus-card-sub">Menghubungkan</div></div>
        </div>
      </div>
      <!-- Panah bawah -->
      <div style="display:flex;flex-direction:column;align-items:center;margin:4px 0;z-index:1;">
        <div style="width:2px;height:20px;background:#2E7D32;opacity:.5;"></div>
        <svg width="14" height="9" viewBox="0 0 14 9"><path d="M7 9 L0 0 L14 0 Z" fill="#2E7D32" opacity=".7"/></svg>
      </div>
      <!-- Step 3: Produk Bernilai -->
      <div style="display:flex;flex-direction:column;align-items:center;text-align:center;z-index:1;">
        <div class="illus-card" style="padding:12px;width:200px;box-sizing:border-box;">
          <span class="illus-card-label" style="display:block;margin-bottom:8px;"><i class="bi bi-bag-check me-1"></i>Menjadi Produk Bernilai</span>
          <div style="width:100%;height:110px;border-radius:8px;overflow:hidden;border:1px solid var(--hairline);">
            <img src="{{ asset('images/hero-produk-jadi.jpg') }}" alt="Produk dari sisa kain" style="width:100%;height:100%;object-fit:cover;display:block;">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ MITRA TERSEDIA ============ -->
<section class="stories" style="padding-top:56px;">
  <div class="wrap">
    <div class="section-head">
      <div><span class="eyebrow">Mitra Aktif</span><h2 class="mb-0">Konveksi yang siap menyalurkan</h2></div>
      <a href="{{ route('register', ['role' => 'umkm']) }}" class="view-all">Gabung sebagai UMKM <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3 mt-2">
      @forelse ($mitraTersedia ?? [] as $mitra)
      <div class="col-6 col-lg-3">
        <div class="card kpi-card text-center h-100" style="padding:20px 14px;">
          <div style="width:52px;height:52px;border-radius:50%;background:var(--forest);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin:0 auto 10px;"><i class="bi bi-building"></i></div>
          <div class="fw-semibold">{{ $mitra->nama_perusahaan }}</div>
          <div class="text-muted small">{{ $mitra->kota }}</div>
          <div class="mt-2"><span class="badge text-bg-success">{{ $mitra->kain_tersedia ?? 0 }} kain tersedia</span></div>
        </div>
      </div>
      @empty
      <p class="text-muted">Belum ada mitra terdaftar.</p>
      @endforelse
    </div>
  </div>
</section>

<!-- ============ PERINGKAT KONVEKSI KONTRIBUSI HIJAU ============ -->
<section class="problem" style="padding-top:56px;">
  <div class="wrap">
    <div class="section-head">
      <div><span class="eyebrow">Peringkat Kontribusi Hijau</span><h2 class="mb-0">Konveksi paling berdampak</h2></div>
      <a href="{{ route('tentang') }}" class="view-all">Lihat dampak lengkap <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="card card-pad mt-3" style="max-width:680px;">
      @forelse ($peringkatKonveksi ?? [] as $i => $k)
      <div class="leader-item">
        <div class="leader-rank"><i class="bi {{ $i === 0 ? 'bi-trophy-fill' : ($i === 1 ? 'bi-award-fill' : ($i === 2 ? 'bi-star-fill' : 'bi-circle-fill')) }}"></i></div>
        <div class="flex-grow-1">
          <div class="leader-name">{{ $k->nama_perusahaan }}</div>
          <div class="small text-muted">{{ $k->kota }}</div>
        </div>
        <div class="text-end">
          <div class="leader-val">{{ number_format($k->impact_score) }} pts</div>
          <div class="small text-muted">{{ number_format($k->total_kain_kg ?? 0) }} Kg disalurkan</div>
        </div>
      </div>
      @empty
      <p class="text-muted small">Belum ada data peringkat.</p>
      @endforelse
    </div>
  </div>
</section>

<!-- ============ GALERI UMKM ============ -->
<section class="stories" style="padding-top:56px;">
  <div class="wrap">
    <div class="section-head">
      <div><span class="eyebrow">Galeri UMKM</span><h2 class="mb-0">Karya nyata dari sisa kain</h2></div>
      <a href="{{ route('cerita-dampak') }}" class="view-all">Lihat semua cerita <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3 mt-2">
      @forelse ($galeriUmkm ?? [] as $story)
      <div class="col-6 col-lg-3">
        <div class="card story-card h-100" style="overflow:hidden;cursor:pointer;transition:transform .18s,box-shadow .18s;"
             onclick="bukaStory('{{ addslashes($story->judul) }}','{{ addslashes($story->cerita) }}','{{ $story->foto ? asset('storage/'.$story->foto) : '' }}','{{ addslashes($story->umkm->nama_umkm ?? 'UMKM') }}')"
             onmouseenter="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.12)'"
             onmouseleave="this.style.transform='';this.style.boxShadow=''">
          @if ($story->foto)
          <div style="height:200px;overflow:hidden;">
            <img src="{{ asset('storage/'.$story->foto) }}" alt="{{ $story->judul }}"
                 style="width:100%;height:100%;object-fit:cover;transition:transform .3s;"
                 onmouseenter="this.style.transform='scale(1.05)'"
                 onmouseleave="this.style.transform='scale(1)'">
          </div>
          @endif
          <div class="story-body p-3">
            <div class="small fw-semibold mb-1">{{ $story->judul }}</div>
            <div class="small text-muted" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $story->cerita }}</div>
            <div class="mt-2 small text-muted">— {{ $story->umkm->nama_umkm ?? 'UMKM' }}</div>
          </div>
        </div>
      </div>
      @empty
      <p class="text-muted">Belum ada galeri karya.</p>
      @endforelse
    </div>

    {{-- Modal detail cerita --}}
    <div class="modal fade" id="modalStory" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;">
          <div style="position:relative;">
            <img id="modalStoryFoto" src="" alt="" style="width:100%;max-height:420px;object-fit:cover;display:block;">
            <button type="button" class="btn-close" data-bs-dismiss="modal"
                    style="position:absolute;top:12px;right:12px;background-color:white;opacity:1;border-radius:50%;padding:8px;"></button>
          </div>
          <div class="modal-body p-4">
            <h5 id="modalStoryJudul" class="fw-bold mb-1"></h5>
            <div class="small text-muted mb-3" id="modalStoryUmkm"></div>
            <p id="modalStoryCerita" class="mb-0" style="line-height:1.7;"></p>
          </div>
        </div>
      </div>
    </div>

    <script>
    function bukaStory(judul, cerita, foto, umkm) {
      document.getElementById('modalStoryJudul').textContent = judul;
      document.getElementById('modalStoryCerita').textContent = cerita;
      document.getElementById('modalStoryUmkm').textContent = '— ' + umkm;
      const imgEl = document.getElementById('modalStoryFoto');
      if (foto) { imgEl.src = foto; imgEl.style.display = 'block'; }
      else { imgEl.style.display = 'none'; }
      new bootstrap.Modal(document.getElementById('modalStory')).show();
    }
    </script>
  </div>
</section>

<!-- ============ ARTIKEL ============ -->
<section class="problem" style="padding-top:56px;">
  <div class="wrap">
    <div class="section-head">
      <div><span class="eyebrow">Artikel</span><h2 class="mb-0">Tips & wawasan tekstil sirkular</h2></div>
    </div>
    <div class="row g-3 mt-2">
      @php
        $artikelStatis = [
          ['icon'=>'<i class="bi bi-scissors"></i>','judul'=>'5 Jenis Sisa Kain yang Paling Banyak Dimanfaatkan UMKM','ringkasan'=>'Denim, katun, sifon, rayon, dan jersey — ini jenis kain yang paling sering diajukan UMKM di platform ReKain.','waktu'=>'10 menit lalu'],
          ['icon'=>'<i class="bi bi-recycle"></i>','judul'=>'Cara Konveksi Menghitung Impact Score di ReKain','ringkasan'=>'Setiap kilogram kain yang disalurkan otomatis menambah Impact Score. Ini cara sistem menghitungnya.','waktu'=>'2 hari lalu'],
          ['icon'=>'<i class="bi bi-flower1"></i>','judul'=>'Dari Sisa Kain ke Tas Jinjing: Cerita UMKM di Bandung','ringkasan'=>'Bagaimana satu UMKM mengubah 12 Kg sisa denim dari konveksi menjadi lebih dari 80 tas jinjing siap jual.','waktu'=>'4 hari lalu'],
          ['icon'=>'<i class="bi bi-lightbulb"></i>','judul'=>'Tips Menulis Pengajuan yang Mudah Disetujui Konveksi','ringkasan'=>'Penjelasan rencana penggunaan kain yang spesifik meningkatkan peluang persetujuan hingga 3x lebih tinggi.','waktu'=>'1 minggu lalu'],
        ];
      @endphp
      @foreach ($artikelStatis as $artikel)
      <div class="col-md-6">
        <div class="card card-pad h-100 d-flex flex-row align-items-start gap-3" style="padding:16px 18px;">
          <div style="font-size:2rem;flex-shrink:0;">{!! $artikel['icon'] !!}</div>
          <div>
            <div class="fw-semibold mb-1" style="font-size:.95rem;line-height:1.4;">{{ $artikel['judul'] }}</div>
            <div class="small text-muted mb-2">{{ $artikel['ringkasan'] }}</div>
            <div class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $artikel['waktu'] }}</div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ============ CTA PENUTUP ============ -->
<section class="cta-banner">
  <div class="wrap text-center">
    <h2>Siap menjadi bagian dari ekonomi sirkular tekstil?</h2>
    <p class="lede" style="margin:0 auto;">Daftar gratis, tunggu verifikasi singkat dari admin, dan mulai berkontribusi hari ini.</p>
    <div class="hero-actions justify-content-center mt-3">
      <a href="{{ route('register', ['role' => 'konveksi']) }}" class="btn btn-primary">Gabung Sebagai Konveksi</a>
      <a href="{{ route('register', ['role' => 'umkm']) }}" class="btn btn-accent">Gabung Sebagai UMKM</a>
    </div>
  </div>
</section>

@endsection
