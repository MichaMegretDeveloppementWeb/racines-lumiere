<section aria-labelledby="reviews-title" aria-roledescription="carrousel" class="rl-wrap rl-reviews rl-section" @if ($reviews !== []) x-data="reviewCarousel({ authors: {{ Js::from(array_column($reviews, 'authorName')) }} })" @endif>
    <div class="rl-reviews-intro">
        <h2 id="reviews-title" class="rl-title">Ce que vous en dites</h2>
        <div class="rl-review-summaries">
            @foreach ($reviewSummaries as $summary)
                <div class="rl-review-summary">
                    <p><span class="rl-review-score">{{ $summary->averageLabel() }}/5</span><span class="rl-review-count">{{ $summary->count }} avis {{ $summary->source->label() }}</span></p>
                    <a href="{{ $summary->profileUrl }}" target="_blank" rel="noopener" class="rl-text-link">Voir les avis<span class="sr-only"> sur {{ $summary->source->label() }} (nouvel onglet)</span></a>
                </div>
            @endforeach
        </div>
    </div>
    @if ($reviews !== [])
        <p id="reviews-help" class="sr-only">Utilisez les flèches gauche et droite pour parcourir les avis. Sur mobile, faites glisser les cartes.</p>
        <div class="rl-review-stage">
            <ul id="review-track" class="rl-review-list" tabindex="0" aria-label="Avis des clientes" aria-describedby="reviews-help" x-ref="track" :data-enhanced="true" :data-dragging="isDragging" @scroll.passive="onScroll" @scrollend="settle" @pointerdown="beginDrag" @pointermove="moveDrag" @pointerup="endDrag" @pointercancel="endDrag" @keydown.left.prevent="previous" @keydown.right.prevent="next" @keydown.home.prevent="goTo(0)" @keydown.end.prevent="goTo(count - 1)">
                @foreach (count($reviews) > 1 ? [-1, 0, 1] : [0] as $copy)
                    @foreach ($reviews as $review)
                        <li class="rl-review" @if ($copy !== 0) data-review-clone aria-hidden="true" inert @endif @if ($review->hasLongBody()) x-data="{ isExpanded: false }" :data-expanded="String(isExpanded)" @endif>
                            <p class="rl-review-stars" role="img" aria-label="{{ $review->rating }} sur 5">
                                @for ($star = 0; $star < $review->rating; $star++)
                                    <x-web.media.icon name="star" class="size-3.5" />
                                @endfor
                            </p>
                            <blockquote>{{ $review->body }}</blockquote>
                            @if ($review->hasLongBody())
                                <button type="button" class="rl-review-more" :aria-expanded="isExpanded" @pointerdown.stop @click="isExpanded = ! isExpanded"><span x-text="isExpanded ? 'Réduire' : 'Lire la suite'">Lire la suite</span><span class="sr-only">, avis de {{ $review->authorName }}</span></button>
                            @endif
                            <p class="rl-review-author">{{ $review->authorName }}</p>
                            <p class="rl-review-date">
                                Avis {{ $review->source->label() }}
                                @if ($review->treatmentLabel !== null)
                                    · {{ $review->treatmentLabel }}
                                @endif
                                @if ($review->reviewedOn !== null)
                                    · <time datetime="{{ $review->reviewedOn->toDateString() }}">{{ $review->reviewedOn->isoFormat('Do MMMM YYYY') }}</time>
                                @endif
                            </p>
                        </li>
                    @endforeach
                @endforeach
            </ul>
            @if (count($reviews) > 1)
                <div class="rl-carousel-controls" x-cloak>
                    <button type="button" class="rl-carousel-button rl-carousel-previous" aria-label="Avis précédents" aria-controls="review-track" @click="previous">
                        <svg viewBox="0 0 52 20" fill="none" aria-hidden="true"><path d="M2 10H50M40 2L50 10L40 18" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </button>
                    <button type="button" class="rl-carousel-button" aria-label="Avis suivants" aria-controls="review-track" @click="next">
                        <svg viewBox="0 0 52 20" fill="none" aria-hidden="true"><path d="M2 10H50M40 2L50 10L40 18" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" /></svg>
                    </button>
                </div>
                <p class="sr-only" aria-live="polite" aria-atomic="true" x-cloak>Avis de <span x-text="activeAuthor"></span></p>
            @endif
        </div>
    @endif
</section>
