<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('heading', 'Admin') — Admin {{ content('brand_name') }} {{ content('brand_accent') }}</title>
    @if (content_image('favicon'))<link rel="icon" href="{{ content_image('favicon') }}" type="image/png">@else<link rel="icon" href="{{ asset('img/favicon.svg') }}" type="image/svg+xml">@endif
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin">
@auth
@php
    $menu = [
        'Pelanggan' => [['admin.dashboard', 'Prospek Masuk', 'admin.dashboard', \App\Models\Lead::where('status', 'baru')->count()]],
        'Produk' => [['admin.cars.index', 'Unit & Harga', 'admin.cars.*'], ['admin.price-images.index', 'Foto Harga', 'admin.price-images.*']],
        'Tampilan situs' => [
            ['admin.banners.index', 'Banner Slider', 'admin.banners.*'],
            ['admin.promos.index', 'Promo', 'admin.promos.*'],
            ['admin.deliveries', 'Galeri Serah Terima', 'admin.deliveries*'],
            ['admin.sales.index', 'Profil Sales', 'admin.sales.*'],
            ['admin.content', 'Konten Situs', 'admin.content*'],
        ],
        'Pengaturan' => [['admin.users.index', 'Akun Admin', 'admin.users.*']],
    ];
@endphp
<div class="adm" id="adm">
    <header class="adm-top">
        <button type="button" class="adm-burger" data-adm-toggle aria-expanded="false" aria-controls="adm-menu"><span class="bars" aria-hidden="true"></span> Menu</button>
        <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
    </header>
    <button type="button" class="adm-backdrop" data-adm-toggle aria-label="Tutup menu" tabindex="-1"></button>

    <aside class="adm-side" id="adm-menu">
        <a class="adm-logo" href="{{ route('admin.dashboard') }}">
            <img src="{{ content_image('logo') ?? asset('img/logo.svg') }}" alt="">
            <span>Admin Panel<small>{{ content('dealer_name') }}</small></span>
        </a>
        <nav class="adm-nav" aria-label="Menu admin">
            @foreach ($menu as $group => $items)
                <h2>{{ $group }}</h2>
                @foreach ($items as $item)
                    @php [$route, $label, $pattern] = $item; $count = $item[3] ?? 0; @endphp
                    <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>
                        {{ $label }}@if ($count)<span class="adm-count" title="{{ $count }} prospek baru">{{ $count }}</span>@endif
                    </a>
                @endforeach
            @endforeach
        </nav>
        <div class="adm-user">
            <strong>{{ auth()->user()->name }}</strong>{{ auth()->user()->email }}
            <div class="row2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat situs</a>
                <form method="post" action="{{ route('admin.logout') }}">@csrf<button>Keluar</button></form>
            </div>
        </div>
    </aside>

    <main class="adm-main" id="konten">
        @hasSection('heading')
            <div class="adm-head">
                <div>
                    <h1>@yield('heading')</h1>
                    @hasSection('subtitle')<p class="adm-sub">@yield('subtitle')</p>@endif
                </div>
                @hasSection('actions')<div class="adm-actions">@yield('actions')</div>@endif
            </div>
        @endif
        @if (session('ok'))<div class="notice" role="status">{{ session('ok') }}</div>@endif
        @if ($errors->any())
            <div class="alert" role="alert"><strong>Mohon periksa isian berikut:</strong><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
</div>
@else
<main class="login-wrap">
    <div>
        @if ($errors->any())<div class="alert" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </div>
</main>
@endauth
<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
