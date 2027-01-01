@props(['faqs', 'heading' => 'h2'])

<div class="faq" id="faqList">
    @foreach ($faqs as $faq)
        <div class="faq-item">
            <{{ $heading }}>
                <button class="faq-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                        data-bs-toggle="collapse" data-bs-target="#faq{{ $loop->index }}"
                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="faq{{ $loop->index }}">
                    {{ $faq->question }}
                    <i class="fas fa-plus" aria-hidden="true"></i>
                </button>
            </{{ $heading }}>
            <div id="faq{{ $loop->index }}" class="collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#faqList">
                <div class="faq-answer">{{ $faq->answer }}</div>
            </div>
        </div>
    @endforeach
</div>
