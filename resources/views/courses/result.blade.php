@extends('layouts.app')
@section('title', 'نتيجة الاختبار')

@section('content')
    <main>
        <section class="section">
            <div class="container message">
                <div class="message-mark icon-star" aria-hidden="true">{{ $attempt->score }}%</div>
                <h1>{{ $attempt->isPassed() ? 'اجتزت الاختبار' : 'لم تجتز الاختبار هذه المرة' }}</h1>
                <p>{{ $exam->title }}</p>
                <p>نتيجتك {{ $attempt->score }}%، وعدد الإجابات الصحيحة {{ $correctCount }}.
                    @if ($attempt->isPassed())
                        التقدير: {{ $attempt->resultLabel() }}.
                    @else
                        درجة النجاح {{ $exam->passing_score }}%. راجع الدروس ثم أعد المحاولة.
                    @endif
                </p>
                <div class="hero-actions">
                    <a class="btn btn-main" href="{{ route('courses.show', $course) }}">العودة إلى الدورة</a>
                    <a class="btn btn-line" href="{{ route('courses.exam.show', $course) }}">إعادة الاختبار</a>
                </div>
            </div>
        </section>
    </main>
@endsection
