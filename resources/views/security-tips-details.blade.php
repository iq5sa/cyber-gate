@extends('layouts.app')
@section('title', $tip->title)

@if ($tip->video_path)
    @section('css')
        <link href="https://vjs.zencdn.net/8.23.4/video-js.css" rel="stylesheet">
    @endsection

    @section('js')
        <script src="https://vjs.zencdn.net/8.23.4/video.min.js"></script>
        <script>
            videojs('video-player', {fluid: true, preload: 'metadata', aspectRatio: '16:9'});
        </script>
    @endsection
@endif

@section('content')
    <main>
        <x-page-head :title="$tip->title" :crumbs="['الإرشادات التوعوية' => route('security_tips')]" long>
            <p class="meta">
                <span><i class="far fa-calendar" aria-hidden="true"></i>{{ $tip->created_at?->translatedFormat('d F Y') }}</span>
                @if ($tip->category)
                    <span><i class="far fa-folder" aria-hidden="true"></i>{{ $tip->category->name }}</span>
                @endif
            </p>
        </x-page-head>

        <section class="section">
            <div class="container article-layout">
                <article class="article">
                    @if ($tip->video_path)
                        <div class="article-media">
                            <video id="video-player" class="video-js vjs-big-play-centered" controls playsinline
                                   poster="{{ asset('storage/'.($tip->video_poster ?: $tip->image)) }}">
                                <source src="{{ asset('storage/'.$tip->video_path) }}" type="video/mp4">
                                <p class="vjs-no-js">يرجى تفعيل JavaScript لمشاهدة الفيديو.</p>
                            </video>
                        </div>
                    @elseif ($tip->image)
                        <div class="article-media">
                            <img src="{{ asset('storage/'.$tip->image) }}" alt="" onerror="this.parentElement.remove()">
                        </div>
                    @endif

                    @if ($tip->excerpt)
                        <p class="article-summary">{{ $tip->excerpt }}</p>
                    @endif

                    <div class="prose">{!! str($tip->content)->markdown()->sanitizeHtml() !!}</div>

                    <div class="article-end">
                        <a href="{{ route('security_tips') }}" class="btn btn-line">العودة إلى الإرشادات</a>
                    </div>
                </article>

                @if ($relatedTips->isNotEmpty())
                    <aside class="related" aria-labelledby="relatedTitle">
                        <h2 id="relatedTitle">إرشادات أخرى</h2>
                        <ul>
                            @foreach ($relatedTips as $related)
                                <li><a href="{{ route('show_tip', $related->slug) }}">{{ $related->title }}</a></li>
                            @endforeach
                        </ul>
                    </aside>
                @endif
            </div>
        </section>
    </main>
@endsection
