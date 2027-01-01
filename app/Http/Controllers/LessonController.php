<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Services\CourseProgress;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function show(Request $request, Course $course, Lesson $lesson)
    {
        $lessons = $course->lessons;
        $doneIds = $request->attributes->get('enrollment')->completedLessons()->pluck('lessons.id');
        $next = $lessons->get($lessons->search(fn (Lesson $item) => $item->is($lesson)) + 1);

        return view('courses.lesson', compact('course', 'lesson', 'lessons', 'doneIds', 'next'));
    }

    public function complete(Request $request, Course $course, Lesson $lesson, CourseProgress $progress)
    {
        $enrollment = $request->attributes->get('enrollment');
        $progress->completeLesson($enrollment, $lesson);

        $next = $course->lessons
            ->whereNotIn('id', $enrollment->completedLessons()->pluck('lessons.id'))
            ->first();

        return redirect()
            ->to($next ? route('courses.lessons.show', [$course, $next]) : route('courses.show', $course))
            ->with('success', $next ? 'تم إنهاء الدرس. هذا درسك التالي.' : 'أنهيت جميع دروس الدورة.');
    }
}
