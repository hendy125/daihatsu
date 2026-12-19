@extends('layouts.site')
@section('title', $promo->title)
@section('description', $promo->summary)
@section('wa_message', wa_text('wa_promo', ['{promo}' => $promo->title]))
@section('content')
<article class="wrap section narrow">
    @if ($promo->banner)<img class="banner" src="{{ $promo->bannerUrl() }}" alt="{{ $promo->title }}">@endif
    <h1>{{ $promo->title }}</h1>
    @if ($promo->ends_at)<p class="chip chip-red">Berlaku sampai {{ $promo->ends_at->translatedFormat('d F Y') }}</p>@endif
    <p class="preline">{{ $promo->body ?: $promo->summary }}</p>
    <p><a class="btn" href="{{ wa_url(wa_text('wa_promo', ['{promo}' => $promo->title])) }}" target="_blank" rel="noopener">{{ content('promo_button') }}</a></p>
    @include('partials.bank')
</article>
@endsection
