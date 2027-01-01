@extends('layouts.app')
@section('title', $exam->title)

@section('content')
    <main>
        <x-page-head :title="$exam->title" :crumbs="['الدورات التدريبية' => route('courses.index'), $course->title => route('courses.show', $course)]" long>
            <p class="meta">
                <span>عدد الأسئلة: {{ $exam->questions->count() }}</span>
                <span>درجة النجاح: {{ $exam->passing_score }}%</span>
            </p>
        </x-page-head>

        <section class="section">
            <div class="container article-layout">
                <form class="article" action="{{ route('courses.exam.submit', $course) }}" method="post">
                    @csrf
                    <x-flash/>

                    @foreach ($exam->questions as $question)
                        <fieldset class="form-block">
                            <legend>{{ $loop->iteration }}. {{ $question->question }}</legend>
                            <div>
                                @foreach ($question->answers as $answer)
                                    <div class="form-check exam-answer">
                                        <input class="form-check-input" type="radio" required
                                               id="answer-{{ $answer->id }}" name="answers[{{ $question->id }}]" value="{{ $answer->id }}"
                                               @checked((string) old("answers.$question->id") === (string) $answer->id)>
                                        <label class="form-check-label" for="answer-{{ $answer->id }}">{{ $answer->answer }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach

                    <button class="btn btn-main" type="submit">إرسال الإجابات</button>
                </form>

                @if ($attempts->isNotEmpty())
                    <aside class="related" aria-labelledby="attemptsTitle">
                        <h2 id="attemptsTitle">محاولاتك السابقة</h2>
                        <ul>
                            @foreach ($attempts as $attempt)
                                <li><a href="{{ route('courses.exam.result', [$course, $attempt]) }}">{{ $attempt->score }}% - {{ $attempt->resultLabel() }}</a></li>
                            @endforeach
                        </ul>
                    </aside>
                @endif
            </div>
        </section>
    </main>
@endsection
