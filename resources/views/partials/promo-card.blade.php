<article class="card promo-card">
    @if ($promo->banner)
        <img src="{{ $promo->bannerUrl() }}" alt="{{ $promo->title }}" loading="lazy">
    @endif
    <div class="body">
        <p class="chip chip-red">Promo @if ($promo->ends_at) s.d. {{ $promo->ends_at->translatedFormat('d F Y') }} @endif</p>
        <h3><a href="{{ route('promo', $promo->slug) }}">{{ $promo->title }}</a></h3>
        <p>{{ $promo->summary }}</p>
        <a class="btn" href="{{ wa_url(wa_text('wa_promo', ['{promo}' => $promo->title])) }}" target="_blank" rel="noopener">{{ content('promo_button') }}</a>
    </div>
</article>
