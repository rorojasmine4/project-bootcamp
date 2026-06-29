@extends('layouts.site')
@section('title', 'Solusi')

@section('content')

<section class="solusi" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Bagaimana ReKain Bekerja</span>
    <h2>Satu alur, dua dampak: lingkungan terjaga, usaha bertumbuh</h2>
    <p class="lede">Alur ini benar-benar berurutan — setiap tahap menjadi prasyarat tahap berikutnya.</p>

    <div class="flow">
      @php
        $steps = [
          ['01','Konveksi Mendaftar','Mendaftar dan menunggu verifikasi admin sebelum bisa mengunggah kain'],
          ['02','Upload Sisa Kain','Foto, jenis, warna, dan berat kain diunggah ke katalog publik'],
          ['03','UMKM Menjelajahi','UMKM mencari & memfilter kain sesuai kebutuhan produksinya'],
          ['04','Pengajuan & Persetujuan','UMKM mengajukan jumlah kain, konveksi meninjau dan menyetujui'],
          ['05','Produk Kreatif Lahir','Kain disalurkan, UMKM mengolahnya, dan membagikan cerita dampaknya'],
        ];
      @endphp
      @foreach ($steps as $i => $step)
        <div class="flow-step {{ $i === 0 ? 'active' : '' }}">
          <div class="flow-node">{{ $step[0] }}</div>
          <h4>{{ $step[1] }}</h4>
          <p>{{ $step[2] }}</p>
        </div>
        @if (!$loop->last)
          <div class="flow-connector"></div>
        @endif
      @endforeach
    </div>
  </div>
</section>

<!-- ============ MANFAAT PER PERAN ============ -->
<section class="problem" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Manfaat untuk Setiap Pihak</span>
    <h2>Apa yang didapat masing-masing peran?</h2>
    <div class="problem-grid">
      <div class="problem-col">
        <h3><i class="bi bi-building me-2"></i>Untuk Konveksi</h3>
        <ul>
          <li>Sustainability Score & badge otomatis dari setiap kontribusi</li>
          <li>Notifikasi real-time setiap ada pengajuan kain masuk</li>
          <li>Posisi di leaderboard kontributor lintas konveksi</li>
          <li>Mengurangi biaya pembuangan limbah produksi</li>
        </ul>
      </div>
      <div class="problem-link"><span class="stitch-v"></span></div>
      <div class="problem-col b">
        <h3><i class="bi bi-scissors me-2"></i>Untuk UMKM</h3>
        <ul>
          <li>Akses katalog kain dari banyak konveksi terverifikasi sekaligus</li>
          <li>Biaya bahan baku jauh lebih rendah dibanding kain baru</li>
          <li>Bisa membagikan cerita dampak yang ditayangkan di landing page</li>
          <li>Notifikasi status pengajuan tanpa perlu mengecek manual</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============ FAQ RINGKAS ============ -->
<section class="stories" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Pertanyaan Umum</span>
    <h2>Hal-hal yang sering ditanyakan</h2>

    <div class="accordion mt-4" id="faqSolusi">
      @php
        $faqs = [
          ['Apakah saya harus diverifikasi dulu untuk bisa pakai ReKain?', 'Ya. Konveksi wajib diverifikasi admin sebelum bisa mengunggah kain ke katalog, dan UMKM hanya bisa mengajukan kain dari konveksi yang sudah terverifikasi — ini menjaga kualitas & kepercayaan di ekosistem.'],
          ['Apakah kain yang diunggah berbayar?', 'Tidak — ReKain adalah platform penyaluran, bukan marketplace jual-beli. Konveksi menyalurkan sisa kain layak guna, UMKM mengajukan kebutuhan sesuai kapasitas produksinya.'],
          ['Bagaimana jika pengajuan saya tidak disetujui?', 'Konveksi berhak meninjau dan menolak pengajuan sesuai ketersediaan stok. Anda akan langsung mendapat notifikasi dan bisa mengajukan ke kain/konveksi lain di katalog.'],
          ['Apa itu Sustainability Score dan badge?', 'Setiap penyaluran yang disetujui menambah Impact Score konveksi secara otomatis. Begitu skor melewati ambang tertentu, badge baru diberikan otomatis tanpa perlu pengajuan manual.'],
        ];
      @endphp
      @foreach ($faqs as $i => $faq)
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">{{ $faq[0] }}</button>
        </h2>
        <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqSolusi">
          <div class="accordion-body text-muted">{{ $faq[1] }}</div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="text-center mt-4">
      <a href="{{ route('register', ['role' => 'konveksi']) }}" class="btn btn-primary">Gabung Sebagai Konveksi</a>
      <a href="{{ route('register', ['role' => 'umkm']) }}" class="btn btn-accent">Gabung Sebagai UMKM</a>
    </div>
  </div>
</section>

@endsection
