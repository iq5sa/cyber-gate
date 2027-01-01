<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = ['course_id', 'title', 'passing_score'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class);
    }

    /**
     * Learners can only take an exam when every question can be answered correctly.
     */
    public function isReady(): bool
    {
        return $this->questions()->exists()
            && $this->questions()
                ->whereDoesntHave('answers', fn ($query) => $query->where('is_correct', true))
                ->doesntExist();
    }
}
