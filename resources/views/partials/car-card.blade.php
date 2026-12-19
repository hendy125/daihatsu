<article class="card car-card">
    <a href="{{ route('car', $car->slug) }}" class="thumb">
        <img src="{{ $car->photoUrl() }}" alt="Daihatsu {{ $car->name }}" loading="lazy" width="640" height="400">
    </a>
    <div class="body">
        <p class="chip">{{ $car->categoryLabel() }}</p>
        <h3><a href="{{ route('car', $car->slug) }}">{{ $car->name }}</a></h3>
        <p class="muted">{{ $car->tagline }}</p>
        <p class="price"><small>{{ content('car_price_label') }}</small> {{ rupiah($car->startingPrice()) }}</p>
        <div class="actions">
            <a class="btn btn-outline" href="{{ route('car', $car->slug) }}">Detail</a>
            <a class="btn" href="{{ wa_url(wa_car_message($car->name)) }}" target="_blank" rel="noopener">{{ content('card_button') }}</a>
        </div>
    </div>
</article>
