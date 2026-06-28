{{-- Pemisah antar-section bermotif gelombang kain.
     Pakai: @include('partials.wave-divider', ['color' => 'var(--paper-2)']) --}}
<div class="wave-divider {{ ($flip ?? false) ? 'flip' : '' }}" aria-hidden="true">
  <svg viewBox="0 0 1440 60" preserveAspectRatio="none">
    <path fill="{{ $color ?? 'var(--cream)' }}" d="M0,30 C180,55 360,5 540,18 C720,31 900,55 1080,40 C1260,25 1350,10 1440,18 L1440,60 L0,60 Z"></path>
  </svg>
</div>
