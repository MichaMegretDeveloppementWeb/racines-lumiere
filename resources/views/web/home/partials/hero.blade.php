<section aria-labelledby="hero-title" class="rl-panel rl-panel-wide rl-hero">
    <div class="rl-hero-copy">
        <h1 id="hero-title">Votre rituel n'est pas écrit, <span>nous le créons avec vous.</span></h1>
        <p class="rl-hero-description">Rituels holistiques pour le corps et le visage.</p>
        <x-web.booking.button>{{ $institute->isOpen ? 'Réserver mon rituel' : 'Réserver dès maintenant' }}</x-web.booking.button>
        <div class="rl-hero-meta">
            <p class="rl-hero-location">{{ $institute->city }}, en Chablais · Sur rendez-vous</p>
            @if ($reviewSummaries !== [])
                <a href="#reviews-title" class="rl-hero-rating">
                    @foreach ($reviewSummaries as $summary)
                        @if (! $loop->first)
                            <span aria-hidden="true">·</span>
                        @endif
                        <span>{{ $summary->averageLabel() }}/5 sur {{ $summary->source->label() }} ({{ $summary->count }} avis)</span>
                    @endforeach
                </a>
            @endif
        </div>
    </div>
    <div class="rl-hero-texture" aria-hidden="true">
        <x-web.media.picture name="home/linen" :widths="[480, 960]" sizes="100vw" alt="" :width="480" :height="320" class="size-full object-cover" />
    </div>
    <div class="rl-hero-image">
        <x-web.media.picture name="home/hero" :widths="[480, 960, 1440]" sizes="100vw" alt="" :width="480" :height="320" is-priority class="size-full object-cover" />
    </div>
</section>
