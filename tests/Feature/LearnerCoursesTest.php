<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearnerCoursesTest extends TestCase
{
    use RefreshDatabase;

    private User $learner;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->learner = User::factory()->create(['email' => 'learner@example.com']);
        $category = CourseCategory::create(['name' => 'الأمن']);
        $this->course = Course::create(['title' => 'Phishing basics', 'category_id' => $category->id, 'is_active' => true]);
    }

    private function lesson(string $title = 'Lesson', array $attributes = []): Lesson
    {
        return $this->course->lessons()->create(['title' => $title, 'content' => "<p>Body of $title</p>", ...$attributes]);
    }

    /** An exam whose questions each have a wrong answer, then a right one. */
    private function exam(int $questions = 5, int $passingScore = 60): Exam
    {
        $exam = Exam::create(['course_id' => $this->course->id, 'title' => 'Final exam', 'passing_score' => $passingScore]);

        for ($i = 1; $i <= $questions; $i++) {
            $question = $exam->questions()->create(['question' => "Question $i"]);
            $question->answers()->create(['answer' => "Wrong $i", 'is_correct' => false]);
            $question->answers()->create(['answer' => "Right $i", 'is_correct' => true]);
        }

        return $exam;
    }

    /** Right answers for the first $right questions, wrong ones for the next $wrong. */
    private function answers(Exam $exam, int $right, int $wrong = 0): array
    {
        return $exam->questions()->with('answers')->get()->take($right + $wrong)->values()
            ->mapWithKeys(fn ($question, $i) => [
                $question->id => $question->answers->firstWhere('is_correct', $i < $right)->id,
            ])->all();
    }

    private function enroll(): Enrollment
    {
        $this->actingAs($this->learner)->post(route('courses.enroll', $this->course))
            ->assertRedirect(route('courses.show', $this->course));

        return Enrollment::sole();
    }

    private function submit(array $answers)
    {
        return $this->post(route('courses.exam.submit', $this->course), ['answers' => $answers]);
    }

    public function test_learner_signs_in_and_out(): void
    {
        $this->get(route('login'))->assertOk();
        $this->post(route('login.store'), ['email' => 'learner@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.store'), ['email' => 'learner@example.com', 'password' => 'password'])
            ->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($this->learner);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_sign_in_is_blocked_after_repeated_failures(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['email' => 'learner@example.com', 'password' => 'wrong']);
        }

        $this->post(route('login.store'), ['email' => 'learner@example.com', 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_there_is_no_public_sign_up(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_guests_can_browse_courses_but_must_sign_in_to_join(): void
    {
        $lesson = $this->lesson();
        $this->exam();

        $this->get(route('courses.index'))->assertOk()->assertSee('Phishing basics');
        $this->get(route('courses.show', $this->course))->assertOk()->assertSee($lesson->title)->assertDontSee('Body of Lesson');
        $this->post(route('courses.enroll', $this->course))->assertRedirect(route('login'));
        $this->get(route('courses.lessons.show', [$this->course, $lesson]))->assertRedirect(route('login'));
        $this->get(route('courses.exam.show', $this->course))->assertRedirect(route('login'));
    }

    public function test_hidden_courses_are_not_reachable(): void
    {
        $lesson = $this->lesson();
        $this->enroll();
        $this->course->update(['is_active' => false]);

        $this->get(route('courses.index'))->assertOk()->assertDontSee('Phishing basics');
        $this->get(route('courses.show', $this->course))->assertNotFound();
        $this->post(route('courses.enroll', $this->course))->assertNotFound();
        $this->get(route('courses.lessons.show', [$this->course, $lesson]))->assertNotFound();
    }

    public function test_joining_twice_keeps_one_enrollment(): void
    {
        $this->enroll();
        $this->enroll();
    }

    public function test_lessons_and_exam_need_enrollment(): void
    {
        $lesson = $this->lesson();
        $exam = $this->exam();
        $this->actingAs($this->learner);

        $this->get(route('courses.lessons.show', [$this->course, $lesson]))->assertRedirect(route('courses.show', $this->course));
        $this->post(route('courses.lessons.complete', [$this->course, $lesson]))->assertRedirect(route('courses.show', $this->course));
        $this->submit($this->answers($exam, 5))->assertRedirect(route('courses.show', $this->course));

        $this->assertSame(0, ExamAttempt::count());
        $this->assertDatabaseEmpty('lesson_completions');
    }

    public function test_lesson_of_another_course_is_not_found(): void
    {
        $this->enroll();
        $other = Course::create(['title' => 'Other', 'category_id' => $this->course->category_id]);
        $foreign = $other->lessons()->create(['title' => 'Foreign']);

        $this->get(route('courses.lessons.show', [$this->course, $foreign]))->assertNotFound();
    }

    public function test_lesson_content_is_shown_without_scripts(): void
    {
        $lesson = $this->lesson('Safe', ['content' => '<p>Hello</p><script>alert(1)</script><p onclick="evil()">Bye</p>']);
        $this->enroll();

        $this->get(route('courses.lessons.show', [$this->course, $lesson]))
            ->assertOk()->assertSee('Hello')->assertDontSee('alert(1)', false)->assertDontSee('evil()', false);
    }

    public function test_lesson_video_kinds(): void
    {
        $kinds = [
            'videos/a.mp4' => ['file', asset('storage/videos/a.mp4')],
            'https://example.com/v.mp4?x=1' => ['file', 'https://example.com/v.mp4?x=1'],
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ' => ['youtube', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
            'https://example.com/watch' => ['link', 'https://example.com/watch'],
        ];

        foreach ($kinds as $value => [$type, $url]) {
            $this->assertSame(compact('type', 'url'), (new Lesson(['video_url' => $value]))->video());
        }

        $this->assertNull((new Lesson)->video());
    }

    public function test_progress_follows_finished_lessons(): void
    {
        [$first, $second] = [$this->lesson('One', ['order' => 1]), $this->lesson('Two', ['order' => 2])];
        $enrollment = $this->enroll();

        $this->post(route('courses.lessons.complete', [$this->course, $first]))
            ->assertRedirect(route('courses.lessons.show', [$this->course, $second]));
        $this->post(route('courses.lessons.complete', [$this->course, $first]));
        $this->assertSame(50, $enrollment->refresh()->progress);
        $this->assertFalse($enrollment->is_completed);

        $this->post(route('courses.lessons.complete', [$this->course, $second]))
            ->assertRedirect(route('courses.show', $this->course));
        $this->assertSame(100, $enrollment->refresh()->progress);
        $this->assertTrue($enrollment->is_completed); // no exam, so the lessons are enough
        $this->assertNotNull($enrollment->completed_at);

        // A lesson added later does not pull a finished course back under 100%
        $third = $this->lesson('Three', ['order' => 3]);
        $this->lesson('Four', ['order' => 4]);
        $this->post(route('courses.lessons.complete', [$this->course, $third]));
        $this->assertSame(100, $enrollment->refresh()->progress);
        $this->assertTrue($enrollment->is_completed);
    }

    public function test_exam_opens_after_all_lessons(): void
    {
        $lesson = $this->lesson();
        $exam = $this->exam();
        $this->enroll();

        $this->get(route('courses.exam.show', $this->course))->assertRedirect(route('courses.show', $this->course));
        $this->submit($this->answers($exam, 5))->assertRedirect(route('courses.show', $this->course));
        $this->assertSame(0, ExamAttempt::count());

        $this->post(route('courses.lessons.complete', [$this->course, $lesson]));
        $this->get(route('courses.exam.show', $this->course))->assertOk()
            ->assertSee('Question 5')->assertDontSee('is_correct');
    }

    public function test_exam_without_a_correct_answer_stays_closed(): void
    {
        $exam = $this->exam(1);
        $exam->questions()->create(['question' => 'Unfinished'])->answers()->create(['answer' => 'No', 'is_correct' => false]);
        $this->enroll();

        $this->get(route('courses.exam.show', $this->course))->assertRedirect(route('courses.show', $this->course));
    }

    public function test_passing_the_exam_completes_the_course(): void
    {
        $exam = $this->exam();
        $enrollment = $this->enroll();

        $response = $this->submit($this->answers($exam, 4, 1));
        $attempt = ExamAttempt::sole();

        $response->assertRedirect(route('courses.exam.result', [$this->course, $attempt]));
        $this->assertSame([80, 'very_good'], [$attempt->score, $attempt->result]);
        $this->assertSame(5, $attempt->answers()->count());
        $this->get(route('courses.exam.result', [$this->course, $attempt]))->assertOk()->assertSee('80%');
        $this->assertTrue($enrollment->refresh()->is_completed);
    }

    public function test_skipped_questions_count_as_wrong(): void
    {
        $exam = $this->exam();
        $this->enroll();

        $this->submit($this->answers($exam, 1));

        $attempt = ExamAttempt::sole();
        $this->assertSame([20, 'failed'], [$attempt->score, $attempt->result]);
    }

    public function test_answer_of_another_question_is_wrong(): void
    {
        $exam = $this->exam(2);
        $this->enroll();
        $right = $this->answers($exam, 2);

        $this->submit(array_combine(array_keys($right), array_reverse($right)));

        $this->assertSame(0, ExamAttempt::sole()->score);
    }

    public function test_exam_pass_mark_decides_the_result_and_retakes_are_kept(): void
    {
        $exam = $this->exam(5, 90);
        $enrollment = $this->enroll();

        $this->submit($this->answers($exam, 4, 1)); // 80%, good elsewhere but below this pass mark
        $this->assertSame('failed', ExamAttempt::sole()->result);
        $this->assertFalse($enrollment->refresh()->is_completed);

        $this->submit($this->answers($exam, 5));
        $this->submit($this->answers($exam, 0, 5));
        $this->assertSame(['failed', 'excellent', 'failed'], ExamAttempt::orderBy('id')->pluck('result')->all());
        $this->assertTrue($enrollment->refresh()->is_completed); // a later fail does not undo it
    }

    public function test_exam_needs_at_least_one_answer(): void
    {
        $this->exam();
        $this->enroll();

        $this->post(route('courses.exam.submit', $this->course))->assertSessionHasErrors('answers');
        $this->assertSame(0, ExamAttempt::count());
    }

    public function test_learners_cannot_see_each_others_results(): void
    {
        $exam = $this->exam();
        $this->enroll();
        $this->submit($this->answers($exam, 5));

        $other = User::factory()->create();
        $this->course->enrollments()->create(['user_id' => $other->id]);

        $this->actingAs($other)->get(route('courses.exam.result', [$this->course, ExamAttempt::sole()]))->assertNotFound();
    }
}
