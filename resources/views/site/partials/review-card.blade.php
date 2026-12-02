{{-- Params: $review --}}
<figure class="review" lang="{{ $review->locale }}">
    @if ($review->rating)
        <div class="stars" role="img" aria-label="{{ __('site.reviews.stars', ['count' => local_digits($review->rating)]) }}">{{ str_repeat('★', $review->rating) }}</div>
    @endif
    <blockquote>{{ $review->body }}</blockquote>
    <figcaption>
        <span class="avatar" aria-hidden="true">{{ mb_substr($review->display_name, 0, 1) }}</span>
        <span><strong>{{ $review->display_name }}</strong><small>{{ __('site.reviews.source.'.$review->source->value) }}</small></span>
    </figcaption>
</figure>
