@extends('layouts.site')
@section('title', 'Cerita Dampak')

@section('content')

<section class="stories" style="padding-top:60px;">
  <div class="wrap">
    <span class="eyebrow">Cerita Dampak</span>
    <h2>Sisa kain yang kini punya cerita baru</h2>
    <p class="lede">Kisah nyata dari UMKM yang mengubah sisa kain menjadi karya bernilai — dikurasi oleh tim ReKain sebelum tayang di sini.</p>

    <div class="story-row" style="flex-wrap:wrap;">
      @forelse ($stories as $story)
      <div class="story-card">
        <div class="story-photo" style="background:{{ $story->gradient }};">
          @if (!empty($story->foto))
            <img src="{{ asset('storage/'.$story->foto) }}" alt="{{ $story->judul }}" style="width:100%;height:100%;object-fit:cover;">
          @endif
          <span class="tag">{{ $story->tag }}</span>
        </div>
        <div class="story-body">
          <h4 class="h6">{{ $story->judul }}</h4>
          <p>{{ $story->cerita }}</p>
          <div class="story-meta">
            <span>{{ $story->umkm }}</span>
            <span>{{ $story->konveksi }}</span>
          </div>
        </div>
      </div>
      @empty
      <p class="text-muted">Belum ada cerita dampak yang tayang. Jadilah yang pertama setelah bergabung!</p>
      @endforelse
    </div>

    <div class="mt-4">{{ $stories->links() }}</div>

    <div class="text-center mt-3">
      <a href="{{ route('register', ['role' => 'umkm']) }}" class="btn btn-accent">Bagikan Cerita Dampak Anda</a>
    </div>
  </div>
</section>

@endsection
