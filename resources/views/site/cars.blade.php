@extends('layouts.site')
@section('title', $category ? 'Daihatsu '.categories()[$category].' Bandung' : content('cars_heading'))
@section('content')
<section class="wrap section">
    <h1>{{ content('cars_heading') }}</h1>
    <nav class="filters" aria-label="Kategori">
        <a href="{{ route('cars') }}" @class(['active' => ! $category])>Semua</a>
        @foreach (categories() as $key => $label)
            <a href="{{ route('cars', ['kategori' => $key]) }}" @class(['active' => $category === $key])>{{ $label }}</a>
        @endforeach
    </nav>
    <div class="grid">
        @forelse ($cars as $car)
            @include('partials.car-card')
        @empty
            <p>Belum ada unit di kategori ini.</p>
        @endforelse
    </div>
</section>
@endsection
