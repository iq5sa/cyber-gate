<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::where('is_active', true)
            ->with('category')
            ->withCount('lessons')
            ->latest()
            ->paginate(12);

        $enrollments = $request->user()
            ? Enrollment::whereBelongsTo($request->user())->get()->keyBy('course_id')
            : collect();

        return view('courses.index', compact('courses', 'enrollments'));
    }

    public function show(Request $request, Course $course)
    {
        abort_unless($course->is_active, 404);

        $course->load('category', 'lessons', 'exam');
        $enrollment = $course->enrollmentFor($request->user());
        $doneIds = $enrollment ? $enrollment->completedLessons()->pluck('lessons.id') : collect();

        return view('courses.show', compact('course', 'enrollment', 'doneIds'));
    }

    public function enroll(Request $request, Course $course)
    {
        abort_unless($course->is_active, 404);

        $course->enrollments()->firstOrCreate(['user_id' => $request->user()->id]);

        return redirect()->route('courses.show', $course)->with('success', 'تم تسجيلك في الدورة.');
    }
}
