@extends('layouts.site')
@section('title', content('seo_promos_title'))
@section('content')
<section class="wrap section">
    <h1>{{ content('promos_heading') }}</h1>
    <div class="grid">
        @forelse ($promos as $promo)
            @include('partials.promo-card')
        @empty
            <p>{{ content('promos_empty') }}</p>
        @endforelse
    </div>
    @include('partials.bank')
</section>
@endsection
