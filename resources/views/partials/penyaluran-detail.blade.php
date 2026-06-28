@php
    $statusSelesai = $penyaluran->status === 'selesai';

    $steps = [
        [
            'label' => 'Diajukan UMKM',
            'done'  => true,
            'date'  => optional($penyaluran->pengajuan)->created_at ?? $penyaluran->created_at,
        ],
        [
            'label' => 'Disetujui Konveksi',
            'done'  => true,
            'date'  => $penyaluran->created_at,
        ],
        [
            'label' => 'Menunggu Pengambilan',
            'done'  => $statusSelesai,
            'active'=> ! $statusSelesai,
            'date'  => $statusSelesai ? $penyaluran->created_at : null,
        ],
        [
            'label' => 'Selesai',
            'done'  => $statusSelesai,
            'date'  => $statusSelesai ? $penyaluran->updated_at : null,
        ],
    ];
@endphp

<div class="row g-4">
    <div class="col-lg-5">
        <div class="detail-photo">
            @if ($penyaluran->kain && $penyaluran->kain->foto)
                <img src="{{ asset('storage/'.$penyaluran->kain->foto) }}" alt="{{ $penyaluran->kain->nama_kain }}">
            @endif
        </div>
    </div>
    <div class="col-lg-7">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h2 class="h4 mb-1">{{ $penyaluran->kain->nama_kain ?? 'Kain' }}</h2>
                <div class="text-muted">{{ number_format($penyaluran->berat_kg, 1) }} Kg &middot; {{ $penyaluran->kode }}</div>
            </div>
            <span class="status-pill {{ str_replace('_','-',$penyaluran->status) }}">{{ $penyaluran->status_label }}</span>
        </div>

        <div class="mt-3">
            <div class="detail-info-row">
                <div class="ic"><i class="bi bi-building"></i></div>
                <div class="flex-grow-1"><div class="lbl">Dari Konveksi</div><div class="val">{{ $penyaluran->konveksi->nama_perusahaan ?? '-' }}</div></div>
            </div>
            <div class="detail-info-row">
                <div class="ic"><i class="bi bi-geo-alt"></i></div>
                <div class="flex-grow-1"><div class="lbl">Lokasi Konveksi</div><div class="val">{{ $penyaluran->konveksi->kota ?? '-' }}</div></div>
            </div>
            <div class="detail-info-row">
                <div class="ic"><i class="bi bi-shop"></i></div>
                <div class="flex-grow-1"><div class="lbl">Diajukan Oleh</div><div class="val">{{ $penyaluran->umkm->nama_umkm ?? '-' }}</div></div>
            </div>
            <div class="detail-info-row">
                <div class="ic"><i class="bi bi-calendar-event"></i></div>
                <div class="flex-grow-1"><div class="lbl">Tanggal Pengajuan</div><div class="val">{{ optional(optional($penyaluran->pengajuan)->created_at)->translatedFormat('d F Y') ?? '-' }}</div></div>
            </div>
            <div class="detail-info-row">
                <div class="ic"><i class="bi bi-flag"></i></div>
                <div class="flex-grow-1">
                    <div class="lbl">Status</div>
                    <div class="val">{{ $penyaluran->status_label }}</div>
                    <div class="text-muted small mt-1">
                        @if ($statusSelesai)
                            Kain sudah diambil/diterima oleh UMKM.
                        @else
                            Konveksi sedang mempersiapkan limbah untuk diambil.
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($penyaluran->catatan)
        <div class="note-box">
            <div class="title">Catatan dari Konveksi</div>
            <div>{{ $penyaluran->catatan }}</div>
        </div>
        @endif

        @isset($showMarkSelesaiAction)
            @if ($showMarkSelesaiAction && ! $statusSelesai)
            <form action="{{ route('konveksi.penyaluran.selesai', $penyaluran) }}" method="POST" class="mt-3">
                @csrf
                <button class="btn btn-forest"><i class="bi bi-check-circle"></i> Tandai Sudah Diambil / Selesai</button>
            </form>
            @endif
        @endisset
    </div>
</div>

<div class="card card-pad mt-4">
    <div class="section-head"><h3 class="h5 mb-0">Alur Penyaluran</h3></div>
    <div class="stepper">
        @foreach ($steps as $s)
        <div class="step {{ $s['done'] ? 'done' : ((!empty($s['active'])) ? 'active' : '') }}">
            <div class="step-dot">
                @if ($s['done'])
                    <i class="bi bi-check-lg"></i>
                @elseif (!empty($s['active']))
                    <i class="bi bi-hourglass-split"></i>
                @else
                    <i class="bi bi-circle"></i>
                @endif
            </div>
            <div class="step-label">{{ $s['label'] }}</div>
            <div class="step-date">{{ $s['date'] ? $s['date']->translatedFormat('d/m/Y') : '-' }}</div>
        </div>
        @endforeach
    </div>
</div>
