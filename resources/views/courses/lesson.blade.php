@extends('layouts.app')
@section('title', $lesson->title)

@php($video = $lesson->video())
@php($isDone = $doneIds->contains($lesson->id))

@section('content')
    <main>
        <x-page-head :title="$lesson->title" :crumbs="['الدورات التدريبية' => route('courses.index'), $course->title => route('courses.show', $course)]" long/>

        <section class="section">
            <div class="container article-layout">
                <article class="article">
                    <x-flash/>

                    @if ($video && $video['type'] === 'link')
                        <p class="article-summary"><a href="{{ $video['url'] }}" target="_blank" rel="noopener noreferrer">مشاهدة فيديو الدرس</a></p>
                    @elseif ($video)
                        <div class="article-media lesson-video">
                            @if ($video['type'] === 'youtube')
                                <iframe src="{{ $video['url'] }}" title="فيديو الدرس: {{ $lesson->title }}" loading="lazy"
                                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            @else
                                <video src="{{ $video['url'] }}" controls playsinline preload="metadata"></video>
                            @endif
                        </div>
                    @endif

                    @if (filled($lesson->content))
                        <div class="prose">{!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($lesson->content)->fileAttachmentsDisk('public')->fileAttachmentsVisibility('public')->toHtml() !!}</div>
                    @endif

                    <div class="article-end hero-actions">
                        @if ($isDone)
                            <span class="course-done"><i class="fas fa-check" aria-hidden="true"></i> أنهيت هذا الدرس</span>
                            @if ($next)
                                <a class="btn btn-main" href="{{ route('courses.lessons.show', [$course, $next]) }}">الدرس التالي</a>
                            @endif
                        @else
                            <form action="{{ route('courses.lessons.complete', [$course, $lesson]) }}" method="post">
                                @csrf
                                <button class="btn btn-main" type="submit">أنهيت هذا الدرس</button>
                            </form>
                        @endif
                        <a class="btn btn-line" href="{{ route('courses.show', $course) }}">العودة إلى الدورة</a>
                    </div>
                </article>

                <aside class="related" aria-labelledby="lessonsTitle">
                    <h2 id="lessonsTitle">دروس الدورة</h2>
                    <ul>
                        @foreach ($lessons as $item)
                            <li>
                                <a href="{{ route('courses.lessons.show', [$course, $item]) }}" @if ($item->is($lesson)) aria-current="page" @endif>
                                    {{ $item->title }}
                                    @if ($doneIds->contains($item->id))
                                        <i class="fas fa-check" aria-hidden="true"></i><span class="visually-hidden">مكتمل</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </section>
    </main>
@endsection
