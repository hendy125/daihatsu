@extends('layouts.site')
@section('content')
@php $hero = $promos->first(); @endphp
@include('partials.slider')
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <p class="eyebrow">{{ content('tagline') }}</p>
            <h1>{{ str_replace('{bulan}', now()->translatedFormat('F Y'), content('hero_title')) }}</h1>
            <p class="lead preline">{{ content('hero_text') ?: ($hero?->summary ?? content('hero_fallback')) }}</p>
            <div class="actions">
                <a class="btn btn-light" href="{{ wa_url($hero ? wa_text('wa_promo', ['{promo}' => $hero->title]) : null) }}" target="_blank" rel="noopener">{{ content('hero_button_wa') }}</a>
                <a class="btn btn-ghost" href="{{ route('simulation') }}">{{ content('hero_button_sim') }}</a>
            </div>
        </div>
        <img src="{{ content_image('hero_image') ?? $hero?->bannerUrl() ?? asset('img/car-placeholder.svg') }}" alt="{{ $hero?->title ?? content('dealer_name') }}" width="640" height="400" fetchpriority="high">
    </div>
</section>

<section class="wrap">
    <div class="profile card">
        @if (content_image('sales_photo'))
            <img src="{{ content_image('sales_photo') }}" alt="{{ content('sales_name') }}" width="160" height="160">
        @else
            <span class="avatar" aria-hidden="true">{{ collect(explode(' ', content('sales_name')))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</span>
        @endif
        <div>
            <p class="chip">{{ content('sales_badge') }}</p>
            <h2>{{ content('sales_name') }}</h2>
            <p class="preline">{{ content('sales_bio') }}</p>
            <div class="actions">
                <a class="btn" href="{{ wa_url() }}" target="_blank" rel="noopener">WhatsApp {{ content('phone') }}</a>
                @if (content('instagram'))<a class="btn btn-outline" href="https://www.instagram.com/{{ content('instagram') }}" target="_blank" rel="noopener">Instagram</a>@endif
                @if (content('tiktok'))<a class="btn btn-outline" href="https://www.tiktok.com/&#64;{{ content('tiktok') }}" target="_blank" rel="noopener">TikTok</a>@endif
            </div>
        </div>
    </div>
</section>

@include('partials.team')

<section class="wrap section">
    <h2>{{ content('advantages_title') }}</h2>
    <ul class="advantages">
        @foreach (content_lines('advantages') as $line)
            @php [$title, $text] = array_pad(array_map('trim', explode('|', $line, 2)), 2, ''); @endphp
            <li><span>{{ $loop->iteration }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
        @endforeach
    </ul>
</section>

<section class="section alt">
    <div class="wrap">
        <div class="head"><h2>{{ content('featured_title') }}</h2><a href="{{ route('cars') }}">Lihat semua unit</a></div>
        <div class="grid">@each('partials.car-card', $featured, 'car')</div>
    </div>
</section>

@if ($promos->isNotEmpty())
<section class="wrap section">
    <div class="head"><h2>{{ content('home_promo_title') }}</h2><a href="{{ route('promos') }}">Semua promo</a></div>
    <div class="grid">@each('partials.promo-card', $promos, 'promo')</div>
</section>
@endif

@if ($deliveries->isNotEmpty())
<section class="wrap section">
    <div class="head"><h2>{{ content('home_gallery_title') }}</h2><a href="{{ route('gallery') }}">Lihat galeri</a></div>
    <div class="photo-grid">
        @foreach ($deliveries as $d)
            <figure><img src="{{ $d->url() }}" alt="{{ $d->caption }}" loading="lazy"><figcaption>{{ $d->caption }}</figcaption></figure>
        @endforeach
    </div>
</section>
@endif

<section class="wrap section">@include('partials.bank')</section>
@endsection
