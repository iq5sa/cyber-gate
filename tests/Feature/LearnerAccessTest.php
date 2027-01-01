<?php

namespace Tests\Feature;

use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LearnerAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_learner_added_by_an_admin_can_use_the_site_but_not_the_admin_panel(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'Learner', 'email' => 'new@example.com', 'password' => 'a-long-password'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => 'new@example.com', 'password' => 'a-long-password'])
            ->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs(User::firstWhere('email', 'new@example.com'));
        $this->get(route('courses.index'))->assertOk();

        foreach (['', '/courses', '/exams', '/questions', '/enrollments', '/exam-attempts', '/users', '/reports'] as $screen) {
            $this->get("/admin$screen")->assertForbidden();
        }
    }

    public function test_editors_manage_courses_and_responders_do_not(): void
    {
        foreach (['courses', 'course-categories', 'lessons', 'exams', 'questions', 'enrollments', 'exam-attempts'] as $screen) {
            $this->actingAs(User::factory()->editor()->create())->get("/admin/$screen")->assertOk();
            $this->actingAs(User::factory()->responder()->create())->get("/admin/$screen")->assertForbidden();
        }
    }
}
