<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model

{
    protected $fillable = ['title', 'description', 'category_id', 'is_active'];
    use HasFactory;

    protected $casts = ['is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(CourseCategory::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    public function exam()
    {
        return $this->hasOne(Exam::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function enrollmentFor(?User $user): ?Enrollment
    {
        return $user ? $this->enrollments()->whereBelongsTo($user)->first() : null;
    }
}
