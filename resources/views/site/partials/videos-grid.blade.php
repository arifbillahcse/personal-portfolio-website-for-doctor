{{-- Params: $videos --}}
<div class="video-grid" data-stagger>
    @foreach ($videos as $video)
        <article class="video-card">
            <button class="thumb" type="button" data-video data-platform="{{ $video->platform->value }}" data-video-id="{{ $video->external_id }}" data-video-url="{{ $video->url }}" aria-label="{{ __('site.videos.play', ['title' => $video->title]) }}">
                <span class="platform {{ $video->platform === \App\Enums\VideoPlatform::YouTube ? 'yt' : 'fb' }}">{{ $video->platform->getLabel() }}</span>
                @if ($thumb = $video->thumbnailUrl())
                    <img class="thumb-img" src="{{ $thumb }}" alt="" loading="lazy">
                @else
                    <svg class="thumb-art" viewBox="0 0 200 180" data-lungs="mini" aria-hidden="true"></svg>
                @endif
                <span class="play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z"/></svg></span>
            </button>
            <h3>{{ $video->title }}</h3>
            @if ($video->description)<p class="v-meta">{{ $video->description }}</p>@endif
        </article>
    @endforeach
</div>
