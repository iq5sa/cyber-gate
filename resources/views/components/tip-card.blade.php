@props(['tip', 'lead' => false, 'heading' => 'h2'])

<article class="tip {{ $lead ? 'tip-lead' : '' }}">
    <div class="tip-thumb">
        <span class="icon-star" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
        @if ($tip->image)
            <img src="{{ asset('storage/'.$tip->image) }}" alt="" loading="lazy" onerror="this.remove()">
        @endif
        @if ($tip->video_path)
            <span class="tip-video"><i class="fas fa-play" aria-hidden="true"></i> فيديو</span>
        @endif
    </div>
    <div>
        <{{ $heading }}><a href="{{ route('show_tip', $tip->slug) }}">{{ $tip->title }}</a></{{ $heading }}>
        <span class="tip-date">{{ $tip->created_at?->since() }}</span>
    </div>
</article>
