<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\DB;

class ExamService
{
    public function __construct(private CourseProgress $progress)
    {
    }

    /**
     * Score and save an attempt, then update the learner's course progress.
     *
     * @param array<int|string, mixed> $answers [question_id => answer_id]
     */
    public function submit(Enrollment $enrollment, Exam $exam, array $answers): ExamAttempt
    {
        $graded = $this->calculateResult($exam, $answers);

        return DB::transaction(function () use ($enrollment, $exam, $graded) {
            $attempt = $exam->attempts()->create([
                'user_id' => $enrollment->user_id,
                'score' => $graded['score'],
                'result' => $graded['result'],
                'submitted_at' => now(),
            ]);

            foreach ($graded['answers'] as $questionId => $answerId) {
                $attempt->answers()->create(['question_id' => $questionId, 'answer_id' => $answerId]);
            }

            $this->progress->sync($enrollment);

            return $attempt;
        });
    }

    /**
     * Calculate exam result. Every question of the exam counts, so a skipped
     * question, or an answer that belongs to another question, is wrong.
     *
     * @param array<int|string, mixed> $answers [question_id => answer_id]
     * @return array{score: int, result: string, answers: array<int, int>}
     */
    public function calculateResult(Exam $exam, array $answers): array
    {
        $questions = $exam->questions()->with('answers')->get();
        $correctCount = 0;
        $accepted = [];

        foreach ($questions as $question) {
            $answer = $question->answers->firstWhere('id', $answers[$question->id] ?? null);

            if ($answer) {
                $accepted[$question->id] = $answer->id;
                $correctCount += $answer->is_correct ? 1 : 0;
            }
        }

        // Rounded down, so a score never reaches a pass mark it has not earned
        $score = $questions->isEmpty() ? 0 : intdiv($correctCount * 100, $questions->count());

        return [
            'score' => $score,
            'result' => $this->getRating($score, $exam->passing_score ?? 60),
            'answers' => $accepted,
        ];
    }

    /**
     * Get rating based on score. Anything under the exam's pass mark is a fail.
     */
    public function getRating(float $score, int $passingScore = 60): string
    {
        return match (true) {
            $score < $passingScore => 'failed',
            $score >= 90 => 'excellent',
            $score >= 75 => 'very_good',
            default => 'good',
        };
    }
}
