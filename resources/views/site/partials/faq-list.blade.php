{{-- Params: $faqs --}}
<div class="faq-list" data-stagger>
    @foreach ($faqs as $faq)
        <details @if ($loop->first) open @endif>
            <summary>{{ $faq->question }}</summary>
            <p>{{ $faq->answer }}</p>
        </details>
    @endforeach
</div>
