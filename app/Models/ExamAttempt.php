<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    protected $fillable = [
        'user_id', 'exam_id', 'score', 'result', 'submitted_at'
    ];

    protected $casts = ['submitted_at' => 'datetime'];

    public function isPassed(): bool
    {
        return $this->result !== 'failed';
    }

    public function resultLabel(): string
    {
        return match ($this->result) {
            'excellent' => 'ممتاز',
            'very_good' => 'جيد جدًا',
            'good' => 'جيد',
            default => 'لم تجتز الاختبار',
        };
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(UserAnswer::class, 'attempt_id');
    }
}
