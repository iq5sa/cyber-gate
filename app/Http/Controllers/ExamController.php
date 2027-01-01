<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\CourseProgress;
use App\Services\ExamService;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function __construct(private CourseProgress $progress) {}

    public function show(Request $request, Course $course)
    {
        $exam = $this->exam($course);

        if (! $this->isOpen($request->attributes->get('enrollment'), $exam)) {
            return $this->closed($course);
        }

        $exam->load('questions.answers');
        $attempts = $exam->attempts()->whereBelongsTo($request->user())->latest('id')->get();

        return view('courses.exam', compact('course', 'exam', 'attempts'));
    }

    public function submit(Request $request, Course $course, ExamService $service)
    {
        $exam = $this->exam($course);
        $enrollment = $request->attributes->get('enrollment');

        if (! $this->isOpen($enrollment, $exam)) {
            return $this->closed($course);
        }

        $data = $request->validate(
            ['answers' => 'required|array', 'answers.*' => 'integer'],
            ['answers.required' => 'أجب عن سؤال واحد على الأقل قبل إرسال الاختبار.'],
        );

        $attempt = $service->submit($enrollment, $exam, $data['answers']);

        return redirect()->route('courses.exam.result', [$course, $attempt]);
    }

    public function result(Request $request, Course $course, ExamAttempt $attempt)
    {
        $exam = $this->exam($course);

        abort_unless($attempt->exam_id === $exam->id && $attempt->user_id === $request->user()->id, 404);

        $correctCount = $attempt->answers()
            ->whereIn('answer_id', fn ($query) => $query->select('id')->from('answers')->where('is_correct', true))
            ->count();

        return view('courses.result', compact('course', 'exam', 'attempt', 'correctCount'));
    }

    private function exam(Course $course): Exam
    {
        return $course->exam ?? abort(404);
    }

    private function isOpen(Enrollment $enrollment, Exam $exam): bool
    {
        return $exam->isReady() && $this->progress->lessonsDone($enrollment);
    }

    private function closed(Course $course)
    {
        return redirect()->route('courses.show', $course)
            ->with('error', 'يفتح الاختبار بعد إنهاء جميع الدروس وعندما تكون أسئلته جاهزة.');
    }
}
