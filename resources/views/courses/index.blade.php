@extends('layouts.app')
@section('title', 'الدورات التدريبية')

@section('content')
    <main>
        <x-page-head title="الدورات التدريبية" lead="دروس قصيرة في الأمن السيبراني، ينتهي كل منها باختبار يقيس ما تعلمته."/>

        <section class="section">
            <div class="container">
                @if ($courses->isEmpty())
                    <p class="empty">لا توجد دورات متاحة حاليًا.</p>
                @else
                    <div class="courses">
                        @foreach ($courses as $course)
                            @php($enrollment = $enrollments->get($course->id))
                            <article class="course-card">
                                <p class="course-category">{{ $course->category?->name }}</p>
                                <h2><a href="{{ route('courses.show', $course) }}">{{ $course->title }}</a></h2>
                                <p class="course-text">{{ Str::limit(html_entity_decode(strip_tags(str_replace('<', ' <', (string) $course->description))), 130) }}</p>
                                <div class="course-foot">
                                    @if ($enrollment?->is_completed)
                                        <span class="course-done"><i class="fas fa-check" aria-hidden="true"></i> مكتملة</span>
                                    @elseif ($enrollment)
                                        <x-progress-bar :value="$enrollment->progress"/>
                                    @else
                                        <span>عدد الدروس: {{ $course->lessons_count }}</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif

                @if ($courses->hasPages())
                    <div class="pages">{{ $courses->links('vendor.pagination.bootstrap-5') }}</div>
                @endif
            </div>
        </section>
    </main>
@endsection
