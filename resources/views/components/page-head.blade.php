@props(['title', 'lead' => null, 'crumbs' => [], 'long' => false])

<section class="page-head {{ $long ? 'page-head-long' : '' }}">
    <div class="container">
        <nav aria-label="مسار التصفح">
            <ol class="crumbs">
                <li><a href="{{ route('home') }}">الرئيسية</a></li>
                @foreach ($crumbs as $label => $url)
                    <li><a href="{{ $url }}">{{ $label }}</a></li>
                @endforeach
                @unless ($long)
                    <li aria-current="page">{{ $title }}</li>
                @endunless
            </ol>
        </nav>
        <h1>{{ $title }}</h1>
        @if ($lead)
            <p class="lead-text">{{ $lead }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
