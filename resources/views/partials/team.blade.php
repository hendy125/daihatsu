@if ($team->isNotEmpty())
<section class="wrap section">
    <h2>{{ content('team_title') }}</h2>
    <div class="grid team">
        @foreach ($team as $person)
            <article class="card body team-card">
                @if ($person->photoUrl())
                    <img src="{{ $person->photoUrl() }}" alt="{{ $person->name }}" width="120" height="120" loading="lazy">
                @else
                    <span class="avatar" aria-hidden="true">{{ $person->initials() }}</span>
                @endif
                <h3>{{ $person->name }}</h3>
                @if ($person->title)<p class="chip">{{ $person->title }}</p>@endif
                @if ($person->bio)<p class="preline">{{ $person->bio }}</p>@endif
                <div class="actions">
                    <a class="btn" href="{{ $person->whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp {{ $person->phone }}</a>
                    @if ($person->instagram)<a class="btn btn-outline" href="https://www.instagram.com/{{ $person->instagram }}" target="_blank" rel="noopener">Instagram</a>@endif
                    @if ($person->tiktok)<a class="btn btn-outline" href="https://www.tiktok.com/&#64;{{ $person->tiktok }}" target="_blank" rel="noopener">TikTok</a>@endif
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif
