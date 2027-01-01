<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Answer;
use Illuminate\Support\Collection;

class ExamService
{
    /**
     * Calculate exam result
     *
     * @param Exam $exam
     * @param array<int, int> $answers [question_id => answer_id]
     * @return array{score: float, result: string}
     */
    public function calculateResult(Exam $exam, array $answers): array
    {
        $questionIds = array_keys($answers);
        $answerIds = array_values($answers);

        // Get all correct answers for submitted questions in ONE query
        $correctAnswers = Answer::whereIn('question_id', $questionIds)
            ->where('is_correct', true)
            ->pluck('id', 'question_id'); // [question_id => correct_answer_id]

        $correctCount = collect($answers)->filter(function ($answerId, $questionId) use ($correctAnswers) {
            return isset($correctAnswers[$questionId])
                && $correctAnswers[$questionId] == $answerId;
        })->count();

        $totalQuestions = count($questionIds);

        $score = $totalQuestions > 0
            ? round(($correctCount / $totalQuestions) * 100, 2)
            : 0;

        return [
            'score' => $score,
            'result' => $this->getRating($score),
        ];
    }

    /**
     * Get rating based on score
     */
    public function getRating(float $score): string
    {
        return match (true) {
            $score >= 90 => 'excellent',
            $score >= 75 => 'very_good',
            $score >= 60 => 'good',
            default => 'failed',
        };
    }
}
