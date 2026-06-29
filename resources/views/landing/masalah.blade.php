@extends('layouts.site')
@section('title', 'Masalah')

@section('content')

<section class="problem" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Mengapa ReKain Hadir</span>
    <h2>Dua sisi masalah yang saling melengkapi jawabannya</h2>
    <p class="lede">Limbah tekstil menumpuk di satu sisi, sementara UMKM kreatif kekurangan bahan baku di sisi lain. ReKain hadir tepat di titik temu kedua persoalan ini.</p>

    <div class="problem-grid">
      <div class="problem-col">
        <h3><i class="bi bi-building me-2"></i>Limbah Tekstil</h3>
        <ul>
          <li>Kain tersisa dari proses produksi konveksi tidak terpakai secara optimal</li>
          <li>Menumpuk di gudang dan berisiko menjadi limbah jangka panjang</li>
          <li>Tidak termanfaatkan karena minim akses penyaluran ke pihak yang membutuhkan</li>
          <li>Berakhir dibakar atau ditimbun — keduanya mencemari lingkungan</li>
        </ul>
      </div>
      <div class="problem-link"><span class="stitch-v"></span></div>
      <div class="problem-col b">
        <h3><i class="bi bi-scissors me-2"></i>UMKM Kreatif</h3>
        <ul>
          <li>Sulit mendapatkan bahan baku kain dengan harga terjangkau dan kualitas layak</li>
          <li>Biaya produksi membengkak akibat ketergantungan pada bahan baku baru</li>
          <li>Potensi kreativitas terhambat karena keterbatasan pasokan bahan</li>
          <li>Tidak punya akses langsung ke konveksi yang sebenarnya kelebihan stok</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============ SKALA PERSOALAN ============ -->
<section class="impact" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.2);">Skala Persoalan</span>
    <h2>Seberapa besar peluang yang masih terbuang?</h2>
    <p class="lede">Industri tekstil Indonesia adalah salah satu kontributor limbah terbesar — sebagian besar sebenarnya masih layak pakai.</p>
    <div class="impact-grid">
      <div class="impact-card">
        <div class="icon"><i class="bi bi-box-seam"></i></div>
        <div class="stat-number">{{ $impact['total_kategori'] }}+</div>
        <div class="label">Kategori sisa kain yang sudah tercatat di ReKain</div>
      </div>
      <div class="impact-card">
        <div class="icon"><i class="bi bi-building"></i></div>
        <div class="stat-number">{{ $impact['total_konveksi'] }}</div>
        <div class="label">Konveksi terverifikasi yang siap menyalurkan sisa produksi</div>
      </div>
      <div class="impact-card">
        <div class="icon"><i class="bi bi-people"></i></div>
        <div class="stat-number">{{ $impact['total_umkm'] }}</div>
        <div class="label">UMKM terverifikasi yang menunggu pasokan bahan baku</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ STUDI KASUS SINGKAT ============ -->
<section class="solusi" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Tanpa ReKain vs Dengan ReKain</span>
    <h2>Perbandingan sebelum dan sesudah</h2>
    <div class="problem-grid">
      <div class="problem-col">
        <h3><i class="bi bi-emoji-frown me-2"></i>Sebelum</h3>
        <ul>
          <li>Konveksi membayar biaya pembuangan limbah kain</li>
          <li>UMKM membeli kain baru dengan harga penuh</li>
          <li>Tidak ada data/jejak dampak lingkungan yang bisa diklaim</li>
        </ul>
      </div>
      <div class="problem-link"><span class="stitch-v"></span></div>
      <div class="problem-col b">
        <h3><i class="bi bi-flower1 me-2"></i>Sesudah Bergabung dengan ReKain</h3>
        <ul>
          <li>Konveksi mendapat Sustainability Score & badge atas kontribusinya</li>
          <li>UMKM mendapat bahan baku dengan biaya jauh lebih rendah</li>
          <li>Kedua pihak punya cerita dampak nyata yang bisa dibagikan ke publik</li>
        </ul>
      </div>
    </div>
    <div class="text-center mt-4">
      <a href="{{ route('solusi') }}" class="btn btn-primary">Lihat Bagaimana ReKain Menjawabnya</a>
    </div>
  </div>
</section>

@endsection
