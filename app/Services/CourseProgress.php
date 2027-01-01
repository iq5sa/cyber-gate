<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Lesson;

class CourseProgress
{
    public function completeLesson(Enrollment $enrollment, Lesson $lesson): void
    {
        $enrollment->completedLessons()->syncWithoutDetaching([$lesson->id]);

        $this->sync($enrollment);
    }

    public function lessonsDone(Enrollment $enrollment): bool
    {
        return $enrollment->course->lessons()
            ->whereNotIn('id', $enrollment->completedLessons()->select('lessons.id'))
            ->doesntExist();
    }

    /**
     * A course is complete when all its lessons are done and its exam, if it has one, is passed.
     * Once complete it stays complete, even if lessons are added later.
     */
    public function sync(Enrollment $enrollment): void
    {
        $course = $enrollment->course;
        $exam = $course->exam;
        $total = $course->lessons()->count();
        $done = $enrollment->completedLessons()->where('course_id', $course->id)->count();

        $examPassed = ! $exam || $exam->attempts()
            ->where('user_id', $enrollment->user_id)
            ->where('result', '!=', 'failed')
            ->exists();

        $completed = $enrollment->is_completed
            || (($total > 0 || $exam) && $done >= $total && $examPassed);

        $enrollment->update([
            'progress' => match (true) {
                (bool) $completed => 100,
                $total > 0 => intdiv($done * 100, $total),
                default => 0,
            },
            'is_completed' => $completed,
            'completed_at' => $completed ? ($enrollment->completed_at ?? now()) : null,
        ]);
    }
}
