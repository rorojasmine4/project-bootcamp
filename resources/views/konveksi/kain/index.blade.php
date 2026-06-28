@extends('layouts.dashboard')
@section('title', 'Katalog Sisa Kain')
@section('page-title', 'Katalog Sisa Kain')
@section('page-sub', 'Kelola sisa kain yang Anda tawarkan ke UMKM')
@section('sidebar-links') @include('partials.sidebar-konveksi') @endsection
@section('sidebar-theme', 'sidebar-light')
@section('topbar-actions')<a href="{{ route('konveksi.kain.create') }}" class="btn btn-forest btn-sm"><i class="bi bi-plus-lg"></i> Upload Sisa Kain</a>@endsection

@section('content')
<div class="card card-pad">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama Kain</th><th>Kategori</th><th>Berat</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($kain as $k)
                <tr>
                    <td>{{ $k->nama_kain }} <div class="text-muted small">{{ $k->warna }} · {{ $k->ukuran }}</div></td>
                    <td>{{ $k->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $k->berat_kg }} Kg</td>
                    <td>
                        @if ($k->status === 'tersedia')<span class="badge text-bg-success">Tersedia</span>
                        @elseif ($k->status === 'diajukan')<span class="badge text-bg-warning">Diajukan</span>
                        @else<span class="badge text-bg-secondary">Tersalurkan</span>@endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('konveksi.kain.edit', $k) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('konveksi.kain.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kain ini?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kain diunggah. <a href="{{ route('konveksi.kain.create') }}">Unggah sekarang</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $kain->links() }}
</div>
@endsection
