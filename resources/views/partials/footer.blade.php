<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <a href="{{ url('/') }}" class="brand" style="color:#fff;margin-bottom:14px;"><img src="{{ asset('logo_rekain.png') }}" alt="ReKain" style="height:56px;width:auto;object-fit:contain;filter:brightness(0) invert(1);"></a>
        <p style="color:rgba(255,255,255,.6);font-size:.88rem;max-width:280px;">Menghubungkan konveksi dan UMKM untuk ekonomi sirkular tekstil yang berkelanjutan.</p>
      </div>
      <div>
        <h4>Tentang</h4>
        <a href="{{ route('masalah') }}">Masalah</a>
        <a href="{{ route('solusi') }}">Cara Kerja</a>
        <a href="{{ route('cerita-dampak') }}">Cerita Dampak</a>
      </div>
      <div>
        <h4>Bantuan</h4>
        <a href="{{ route('dampak') }}">Dampak</a>
        <a href="{{ route('kontak') }}">Kontak</a>
      </div>
      <div>
        <h4>Legal</h4>
        <a href="{{ url('/privasi') }}">Kebijakan Privasi</a>
        <a href="{{ url('/syarat') }}">Syarat &amp; Ketentuan</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© {{ date('Y') }} ReKain. Dari sisa, menjadi karya.</span>
      <span>Dibuat untuk ekonomi sirkular Indonesia <i class="bi bi-flower1 ms-1"></i></span>
    </div>
  </div>
</footer>
