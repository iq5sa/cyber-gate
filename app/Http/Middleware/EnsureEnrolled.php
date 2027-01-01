<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lessons and exams are only for learners who joined the course.
 */
class EnsureEnrolled
{
    public function handle(Request $request, Closure $next): Response
    {
        $course = $request->route('course');

        abort_unless($course->is_active, 404);

        $enrollment = $course->enrollmentFor($request->user());

        if (! $enrollment) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'سجّل في الدورة أولًا لفتح دروسها واختبارها.');
        }

        $enrollment->setRelation('course', $course);
        $request->attributes->set('enrollment', $enrollment);

        return $next($request);
    }
}
