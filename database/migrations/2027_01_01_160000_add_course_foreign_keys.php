<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Deleting a course removes its lessons, exam, questions and answers.
 * An exam that has learner results can't be deleted, so its course can't be either.
 */
return new class extends Migration
{
    /** Child table => [column, parent table], parents first. */
    private array $content = [
        'lessons' => ['course_id', 'courses'],
        'exams' => ['course_id', 'courses'],
        'questions' => ['exam_id', 'exams'],
        'answers' => ['question_id', 'questions'],
    ];

    public function up(): void
    {
        // Learner results are never deleted here: stop before changing anything
        $stranded = DB::table('exam_attempts')
            ->whereNotIn('exam_id', DB::table('exams')
                ->whereIn('course_id', DB::table('courses')->select('id'))
                ->select('id'))
            ->count();

        if ($stranded > 0) {
            throw new RuntimeException("$stranded exam results belong to a deleted course or exam. Decide what to do with them, then run this migration again.");
        }

        // Content left behind by parents that were already deleted
        foreach ($this->content as $table => [$column, $parent]) {
            $this->orphans($table, $column, $parent)->delete();
        }

        foreach ($this->content as $table => [$column, $parent]) {
            Schema::table($table, fn (Blueprint $blueprint) => $blueprint
                ->foreign($column)->references('id')->on($parent)->cascadeOnDelete());
        }

        Schema::table('exam_attempts', fn (Blueprint $table) => $table
            ->foreign('exam_id')->references('id')->on('exams')->restrictOnDelete());
    }

    public function down(): void
    {
        Schema::table('exam_attempts', fn (Blueprint $table) => $table->dropForeign(['exam_id']));

        foreach (array_reverse($this->content) as $table => [$column]) {
            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropForeign([$column]));
        }
    }

    private function orphans(string $table, string $column, string $parent): Builder
    {
        return DB::table($table)->whereNotIn($column, DB::table($parent)->select('id'));
    }
};
