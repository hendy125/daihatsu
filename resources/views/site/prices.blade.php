@extends('layouts.site')
@section('title', content('seo_prices_title'))
@section('description', content('seo_prices_description'))
@section('content')
<section class="wrap section {{ $images->isNotEmpty() ? '' : 'narrow' }}">
  <div class="prices-page">
    <h1>{{ content('prices_heading') }}</h1>
    @include('partials.price-note')
    @foreach ($images as $image)
        <figure class="price-photo">
            <a href="{{ $image->url() }}" data-lightbox="harga" data-caption="{{ $image->title }}" aria-label="Perbesar: {{ $image->title }}">
                <img src="{{ $image->url() }}" alt="{{ $image->title }}" @if (! $loop->first) loading="lazy" @endif>
            </a>
            <figcaption>{{ $image->title }} <small class="muted">— klik untuk memperbesar</small></figcaption>
        </figure>
    @endforeach
    @if ($showText)
    @foreach ($cars as $car)
        <details class="price-group" @if ($loop->first) open @endif>
            <summary><strong>{{ $car->name }}</strong> <span>mulai {{ rupiah($car->startingPrice()) }}</span></summary>
            <table class="prices">
                <tbody>
                @foreach ($car->variants as $variant)
                    <tr>
                        <td>{{ $variant->name }}</td>
                        <td class="num">{{ rupiah($variant->price) }}</td>
                        <td><a href="{{ wa_url(wa_car_message($car->name, $variant->name)) }}" target="_blank" rel="noopener">Tanya</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </details>
    @endforeach
    @endif
  </div>
</section>
@endsection
