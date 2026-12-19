@extends('layouts.site')
@section('title', content('seo_contact_title'))
@section('content')
<section class="wrap section narrow">
    <h1>{{ content('contact_heading') }}</h1>
    <div class="profile card">
        @if (content_image('sales_photo'))
            <img src="{{ content_image('sales_photo') }}" alt="{{ content('sales_name') }}" width="160" height="160">
        @else
            <span class="avatar" aria-hidden="true">{{ collect(explode(' ', content('sales_name')))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</span>
        @endif
        <div>
            <h2>{{ content('sales_name') }}</h2>
            <p>{{ content('sales_title') }} — {{ content('dealer_name') }}<br>{{ content('company') }}</p>
            <p class="preline">{{ content('address') }}</p>
            <p>WhatsApp/Telepon: <a href="tel:+{{ wa_number() }}">{{ content('phone') }}</a><br>
                Email: <a href="mailto:{{ content('email') }}">{{ content('email') }}</a></p>
            <p><a class="btn" href="{{ wa_url() }}" target="_blank" rel="noopener">{{ content('hero_button_wa') }}</a></p>
        </div>
    </div>
    @include('partials.team')
    @if (content('map_query'))
        <iframe class="map" title="Peta {{ content('dealer_name') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps?q={{ urlencode(content('map_query')) }}&output=embed"></iframe>
    @endif
    @include('partials.bank')
</section>
@endsection
