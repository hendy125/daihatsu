@extends('layouts.site')
@section('title', 'Harga Daihatsu '.$car->name.' Bandung')
@section('description', strtr(content('seo_car_description'), ['{unit}' => $car->name, '{harga}' => rupiah($car->startingPrice())]))
@section('wa_message', wa_car_message($car->name))
@if ($car->images->isNotEmpty())@section('image', $car->photoUrl())@endif
@section('content')
<section class="wrap section">
    <p class="crumbs"><a href="{{ route('cars') }}">Produk</a> / <a href="{{ route('cars', ['kategori' => $car->category]) }}">{{ $car->categoryLabel() }}</a></p>
    <div class="detail">
        <div class="gallery">
            <img id="main-photo" src="{{ $car->photoUrl() }}" alt="Daihatsu {{ $car->name }}" width="640" height="400">
            @if ($car->images->count() > 1)
                <div class="thumbs">
                    @foreach ($car->images as $image)
                        <button type="button" data-photo="{{ $image->url() }}"><img src="{{ $image->url() }}" alt="Foto {{ $loop->iteration }} Daihatsu {{ $car->name }}" loading="lazy"></button>
                    @endforeach
                </div>
            @endif
        </div>
        <div>
            <h1>Daihatsu {{ $car->name }}</h1>
            <p class="muted">{{ $car->tagline }}</p>
            <p class="price big"><small>{{ content('car_price_label') }}</small> {{ rupiah($car->startingPrice()) }}</p>
            <p>{{ $car->description }}</p>
            <dl class="specs">
                @foreach ($car->specList() as [$label, $value])
                    <dt>{{ $label }}</dt><dd>{{ $value }}</dd>
                @endforeach
            </dl>
            <div class="actions">
                <a class="btn" href="{{ wa_url(wa_car_message($car->name)) }}" target="_blank" rel="noopener">{{ content('car_consult_button') }} {{ $car->name }}</a>
                <a class="btn btn-outline" href="{{ route('simulation', ['unit' => $car->slug]) }}">{{ content('car_simulation_button') }}</a>
            </div>
        </div>
    </div>

    <h2>{{ content('car_prices_title') }}</h2>
    <table class="prices">
        <thead><tr><th>Tipe</th><th>Harga OTR</th><th><span class="sr">Tanya</span></th></tr></thead>
        <tbody>
        @foreach ($car->variants as $variant)
            <tr>
                <td>{{ $car->name }} {{ $variant->name }}</td>
                <td class="num">{{ rupiah($variant->price) }}</td>
                <td><a href="{{ wa_url(wa_car_message($car->name, $variant->name)) }}" target="_blank" rel="noopener">Tanya</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @include('partials.price-note')

    @if ($others->isNotEmpty())
        <h2>{{ content('car_others_title') }}</h2>
        <div class="grid">@each('partials.car-card', $others, 'car')</div>
    @endif
</section>
@endsection
