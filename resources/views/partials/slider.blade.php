@if ($banners->isNotEmpty())
<section class="slider" aria-roledescription="carousel" aria-label="Banner promo" data-interval="{{ max(2, (int) content('slider_interval')) * 1000 }}">
    <div class="slides">
        @foreach ($banners as $banner)
            @php
                $picture = '<picture>'.($banner->mobileUrl() ? '<source media="(max-width: 700px)" srcset="'.e($banner->mobileUrl()).'">' : '')
                    .'<img src="'.e($banner->imageUrl()).'" alt="'.e($banner->title).'" '.($loop->first ? 'fetchpriority="high"' : 'loading="lazy"').'></picture>';
            @endphp
            <div class="slide" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $loop->count }}" @if (! $loop->first) aria-hidden="true" @endif>
                @if ($banner->link)
                    <a href="{{ $banner->link }}" @if (str_starts_with($banner->link, 'http')) target="_blank" rel="noopener" @endif tabindex="{{ $loop->first ? 0 : -1 }}">{!! $picture !!}</a>
                @else
                    {!! $picture !!}
                @endif
            </div>
        @endforeach
    </div>
    @if ($banners->count() > 1)
        <button type="button" class="slider-nav prev" aria-label="Banner sebelumnya">&#8249;</button>
        <button type="button" class="slider-nav next" aria-label="Banner berikutnya">&#8250;</button>
        <div class="dots">
            @foreach ($banners as $banner)
                <button type="button" aria-label="Ke banner {{ $loop->iteration }}" @if ($loop->first) aria-current="true" @endif></button>
            @endforeach
        </div>
    @endif
</section>
@endif
