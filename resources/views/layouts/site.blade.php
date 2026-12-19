<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $pageTitle = trim($__env->yieldContent('title')) ?: e(content('seo_title'));
        $pageDesc = trim($__env->yieldContent('description')) ?: e(content('seo_description'));
    @endphp
    <title>{!! $pageTitle !!} | {{ content('dealer_name') }}</title>
    <meta name="description" content="{!! $pageDesc !!}">
    <link rel="canonical" href="{{ url()->current() }}{{ request('kategori') ? '?kategori='.urlencode(request('kategori')) : '' }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{!! $pageTitle !!}">
    <meta property="og:description" content="{!! $pageDesc !!}">
    <meta property="og:url" content="{{ url()->current() }}">
    @hasSection('image')
        <meta property="og:image" content="@yield('image')">
    @elseif (content_image('share_image'))
        <meta property="og:image" content="{{ content_image('share_image') }}">
    @endif
    <meta name="theme-color" content="#d71226">
    @if (content_image('favicon'))
        <link rel="icon" href="{{ content_image('favicon') }}" type="image/png">
        <link rel="apple-touch-icon" href="{{ content_image('favicon') }}">
    @else
        <link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">
    @endif
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'AutoDealer',
            'name' => content('dealer_name'),
            'legalName' => content('company'),
            'telephone' => '+'.wa_number(),
            'email' => content('email'),
            'url' => route('home'),
            'areaServed' => ['Bandung', 'Jawa Barat'],
            'sameAs' => array_values(array_filter([
                content('instagram') ? 'https://www.instagram.com/'.content('instagram') : null,
                content('tiktok') ? 'https://www.tiktok.com/@'.content('tiktok') : null,
            ])),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
</head>
<body>
<a class="skip" href="#konten">Lompat ke konten</a>
<header class="site-header">
    <div class="wrap bar">
        <a href="{{ route('home') }}" class="brand">
            <img class="brand-logo" src="{{ content_image('logo') ?? asset('img/logo.svg') }}" alt="" width="44" height="44">
            <span class="brand-text"><strong>{{ content('brand_name') }} <span>{{ content('brand_accent') }}</span></strong><small>{{ content('brand_sub') }}</small></span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu">Menu</button>
        <nav id="menu" class="menu" aria-label="Menu utama">
            @foreach (['home', 'cars', 'prices', 'promos', 'simulation', 'gallery', 'contact'] as $route)
                <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ content('menu_'.$route) }}</a>
            @endforeach
        </nav>
    </div>
</header>

<main id="konten">@yield('content')</main>

<footer class="site-footer">
    <div class="wrap cols footer-cols">
        <div>
            <a href="{{ route('home') }}" class="footer-brand" aria-label="{{ content('dealer_name') }}">
                <img class="footer-logo" src="{{ content_image('logo') ?? asset('img/logo.svg') }}" alt="" width="56" height="56">
                <span class="tagline">{{ content('tagline') }}</span>
            </a>
            <p>{{ content('dealer_name') }}<br>{{ content('company') }}</p>
            <p class="preline">{{ content('address') }}</p>
        </div>
        <div>
            <h2>{{ content('footer_map_heading') }}</h2>
            @if (content('map_query'))
                <iframe class="footer-map" title="Peta {{ content('dealer_name') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps?q={{ urlencode(content('map_query')) }}&output=embed"></iframe>
                <p class="small"><a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(content('map_query')) }}" target="_blank" rel="noopener">Buka di Google Maps</a></p>
            @endif
        </div>
        <div>
            <h2>{{ content('footer_contact_heading') }}</h2>
            <p>{{ content('sales_name') }}<br>
                <a href="{{ wa_url() }}" target="_blank" rel="noopener">WhatsApp {{ content('phone') }}</a><br>
                <a href="mailto:{{ content('email') }}">{{ content('email') }}</a></p>
            <p>
                @if (content('instagram'))<a href="https://www.instagram.com/{{ content('instagram') }}" target="_blank" rel="noopener">Instagram &#64;{{ content('instagram') }}</a><br>@endif
                @if (content('tiktok'))<a href="https://www.tiktok.com/&#64;{{ content('tiktok') }}" target="_blank" rel="noopener">TikTok &#64;{{ content('tiktok') }}</a>@endif
            </p>
        </div>
    </div>
    <p class="wrap small copyright">© {{ date('Y') }} {{ content('sales_name') }} — {{ content('dealer_name') }}. {{ content('footer_copyright') }}</p>
</footer>

<a class="wa-float" href="{{ wa_url($__env->hasSection('wa_message') ? html_entity_decode($__env->yieldContent('wa_message'), ENT_QUOTES) : null) }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp dengan sales">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.600 15.100L2 22l5-1.300A10 10 0 1 0 12 2Zm0 18.200a8.200 8.200 0 0 1-4.200-1.200l-.3-.2-3 .8.8-2.900-.2-.3A8.200 8.200 0 1 1 12 20.200Zm-3.400-12.600c.2 0 .4 0 .6.400l.8 1.900c.1.2 0 .4-.1.5l-.5.7c-.2.2-.2.4 0 .6a7 7 0 0 0 3.200 2.800c.3.1.4.1.6-.1l.8-1c.2-.2.4-.2.6-.1l1.800.9c.3.1.4.2.4.400 0 .5-.2 1.200-.8 1.600-.6.500-1.600.7-3 .2a10 10 0 0 1-4.800-4.200c-.7-1.200-.8-2.200-.5-3 .3-.8 1-1.600 1.400-1.600Z"/></svg>
    <span>{{ content('float_button') }}</span>
</a>
<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
