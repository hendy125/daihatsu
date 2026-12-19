@extends('layouts.site')
@section('title', content('seo_gallery_title'))
@section('content')
<section class="wrap section">
    <h1>{{ content('gallery_heading') }}</h1>
    <div class="photo-grid">
        @forelse ($deliveries as $d)
            <figure>
                <a href="{{ $d->url() }}" data-lightbox="galeri" data-caption="{{ $d->caption }}" aria-label="Perbesar foto: {{ $d->caption }}"><img src="{{ $d->url() }}" alt="{{ $d->caption }}" loading="lazy"></a>
                <figcaption>{{ $d->caption }} @if ($d->delivered_at)<small>{{ $d->delivered_at->translatedFormat('F Y') }}</small>@endif</figcaption>
            </figure>
        @empty
            <p>{{ content('gallery_empty') }}
                @if (content('instagram'))<a href="https://www.instagram.com/{{ content('instagram') }}" target="_blank" rel="noopener">Instagram &#64;{{ content('instagram') }}</a>@endif
            </p>
        @endforelse
    </div>
    {{ $deliveries->links('partials.pager') }}
</section>
@endsection
