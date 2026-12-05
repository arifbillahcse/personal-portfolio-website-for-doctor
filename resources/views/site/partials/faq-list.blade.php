{{-- Params: $faqs --}}
<div class="faq-list" data-stagger>
    @foreach ($faqs as $faq)
        <details @if ($loop->first) open @endif>
            <summary><span class="faq-n" aria-hidden="true">{{ local_digits(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span><span class="faq-q">{{ $faq->question }}</span></summary>
            <p>{{ $faq->answer }}</p>
        </details>
    @endforeach
</div>
