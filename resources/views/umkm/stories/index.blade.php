@extends('layouts.dashboard')
@section('title', 'Cerita Dampak')
@section('page-title', 'Cerita Dampak Saya')
@section('sidebar-links') @include('partials.sidebar-umkm') @endsection
@section('sidebar-theme', 'sidebar-light')
@section('sidebar-foot'){{ $umkm->nama_umkm ?? 'UMKM' }}@endsection
@section('topbar-actions')<button class="btn btn-terra btn-sm" data-bs-toggle="modal" data-bs-target="#tambahCerita"><i class="bi bi-plus-lg"></i> Tambah Cerita</button>@endsection

@section('content')
<div class="row g-3">
    @forelse ($stories as $story)
    <div class="col-md-4">
        <div class="card story-card h-100">
            <div class="story-photo">@if ($story->foto)<img src="{{ asset('storage/'.$story->foto) }}" style="width:100%;height:100%;object-fit:cover;">@endif</div>
            <div class="story-body">
                <h4 class="h6">{{ $story->judul }}</h4>
                <p class="small">{{ $story->cerita }}</p>
                <div class="story-meta">
                    @if ($story->status_publikasi === 'tampil')<span class="badge text-bg-success">Tayang</span>
                    @elseif ($story->status_publikasi === 'menunggu')<span class="badge text-bg-warning">Menunggu Kurasi</span>
                    @else<span class="badge text-bg-danger">Ditolak</span>@endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <p class="text-muted">Anda belum membagikan cerita dampak.</p>
    @endforelse
</div>
{{ $stories->links() }}

{{-- Modal tambah cerita: foto WAJIB --}}
<div class="modal fade" id="tambahCerita" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('umkm.stories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header"><h5 class="modal-title">Tambah Cerita Dampak</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Judul</label><input name="judul" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Cerita</label><textarea name="cerita" class="form-control" rows="3" required></textarea></div>
            <div class="mb-3">
                <label class="form-label">Foto <span class="text-danger">*</span> <small class="text-muted">(wajib diisi)</small></label>
                {{-- Upload area kustom dengan preview --}}
                <div class="upload-box" id="uploadBoxStory" style="cursor:pointer;text-align:center;margin-bottom:8px;"
                     onclick="document.getElementById('fotoStory').click()">
                  <img id="previewStory" src="" alt="" style="display:none;max-height:130px;border-radius:8px;object-fit:cover;margin-bottom:6px;">
                  <div id="uploadPromptStory">
                    <i class="bi bi-image fs-4 d-block mb-1"></i>
                    Klik untuk pilih foto
                  </div>
                  <div id="uploadNameStory" class="small text-forest mt-1" style="display:none;"></div>
                </div>
                <input type="file" id="fotoStory" name="foto" accept="image/jpeg,image/png,image/webp,image/gif"
                       style="display:none" required
                       onchange="previewFotoStory(this)">
                <div class="form-text">Format JPG/PNG/WebP, maks 4MB.</div>
            </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-terra">Kirim</button></div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
function previewFotoStory(input) {
  const file = input.files[0];
  if (!file) return;
  if (file.size > 4 * 1024 * 1024) {
    alert('Ukuran foto melebihi 4MB. Pilih foto yang lebih kecil.');
    input.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = function(e) {
    const preview = document.getElementById('previewStory');
    const prompt  = document.getElementById('uploadPromptStory');
    const nameEl  = document.getElementById('uploadNameStory');
    preview.src = e.target.result;
    preview.style.display = 'block';
    prompt.style.display  = 'none';
    nameEl.textContent    = '✓ ' + file.name;
    nameEl.style.display  = 'block';
  };
  reader.readAsDataURL(file);
}
</script>
@endpush
@endsection
