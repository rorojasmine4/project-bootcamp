{{-- Ilustrasi watermark "gulungan kain" — dekoratif, opacity rendah, tidak mengganggu teks.
     Pakai: @include('partials.illustration-roll', ['style' => 'top:-40px;right:-60px;width:380px;height:380px;']) --}}
<div class="deco-illustration" style="{{ $style ?? 'top:0;right:0;width:320px;height:320px;' }}" aria-hidden="true">
  <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
    <!-- gulungan kain (fabric roll) -->
    <ellipse cx="48" cy="100" rx="14" ry="58" fill="var(--forest)"/>
    <rect x="48" y="42" width="120" height="116" rx="10" fill="var(--sage)"/>
    <ellipse cx="168" cy="100" rx="14" ry="58" fill="var(--terracotta)"/>
    <!-- lipatan kain terurai -->
    <path d="M62 158 C 80 178, 110 178, 130 160 C 150 144, 150 170, 168 158 L168 196 L62 196 Z" fill="var(--forest)"/>
    <!-- garis jahitan -->
    <path d="M60 60 L156 60" stroke="var(--cream)" stroke-width="2" stroke-dasharray="4 6"/>
    <path d="M60 80 L156 80" stroke="var(--cream)" stroke-width="2" stroke-dasharray="4 6"/>
    <path d="M60 100 L156 100" stroke="var(--cream)" stroke-width="2" stroke-dasharray="4 6"/>
    <path d="M60 120 L156 120" stroke="var(--cream)" stroke-width="2" stroke-dasharray="4 6"/>
    <path d="M60 140 L156 140" stroke="var(--cream)" stroke-width="2" stroke-dasharray="4 6"/>
  </svg>
</div>
