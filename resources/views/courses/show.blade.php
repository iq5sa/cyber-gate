@extends('layouts.app')
@section('title', $course->title)

@php($lessonsDone = $enrollment && $course->lessons->pluck('id')->diff($doneIds)->isEmpty())

@section('content')
    <main>
        <x-page-head :title="$course->title" :crumbs="['الدورات التدريبية' => route('courses.index')]" long>
            <p class="meta">
                @if ($course->category)
                    <span><i class="far fa-folder" aria-hidden="true"></i>{{ $course->category->name }}</span>
                @endif
                <span><i class="far fa-file-alt" aria-hidden="true"></i>عدد الدروس: {{ $course->lessons->count() }}</span>
            </p>
        </x-page-head>

        <section class="section">
            <div class="container article-layout">
                <div class="article">
                    <x-flash/>

                    @if (filled($course->description))
                        <div class="prose">{!! str($course->description)->sanitizeHtml() !!}</div>
                    @endif

                    <h2 class="course-heading">الدروس</h2>
                    @if ($course->lessons->isEmpty())
                        <p class="empty">لم تُضف دروس إلى هذه الدورة بعد.</p>
                    @else
                        <ol class="lessons">
                            @foreach ($course->lessons as $lesson)
                                <li>
                                    <span class="lesson-number" aria-hidden="true">{{ $loop->iteration }}</span>
                                    @if ($enrollment)
                                        <a href="{{ route('courses.lessons.show', [$course, $lesson]) }}">{{ $lesson->title }}</a>
                                    @else
                                        <span>{{ $lesson->title }}</span>
                                    @endif
                                    @if ($doneIds->contains($lesson->id))
                                        <span class="course-done"><i class="fas fa-check" aria-hidden="true"></i> مكتمل</span>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                <aside class="related course-aside">
                    @if (! $enrollment)
                        <h2>انضم إلى الدورة</h2>
                        @auth
                            <p>سجّل لفتح الدروس وحفظ تقدمك.</p>
                            <form action="{{ route('courses.enroll', $course) }}" method="post">
                                @csrf
                                <button class="btn btn-main w-100" type="submit">التسجيل في الدورة</button>
                            </form>
                        @else
                            <p>سجّل الدخول بحسابك أولًا للانضمام إلى الدورة.</p>
                            <a class="btn btn-main w-100" href="{{ route('login') }}">تسجيل الدخول</a>
                        @endauth
                    @else
                        <h2>{{ $enrollment->is_completed ? 'أكملت هذه الدورة' : 'تقدمك' }}</h2>
                        <x-progress-bar :value="$enrollment->progress"/>

                        @if ($course->exam)
                            <h2>{{ $course->exam->title }}</h2>
                            <p>درجة النجاح: {{ $course->exam->passing_score }}%</p>
                            @if (! $course->exam->isReady())
                                <p>الاختبار قيد الإعداد.</p>
                            @elseif ($lessonsDone)
                                <a class="btn btn-main w-100" href="{{ route('courses.exam.show', $course) }}">الذهاب إلى الاختبار</a>
                            @else
                                <p>يفتح الاختبار بعد إنهاء جميع الدروس.</p>
                            @endif
                        @endif
                    @endif
                </aside>
            </div>
        </section>
    </main>
@endsection
