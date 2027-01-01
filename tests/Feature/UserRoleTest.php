<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    public static function access(): array
    {
        $content = ['courses', 'course-categories', 'lessons', 'exams', 'questions', 'enrollments', 'exam-attempts', 'faqs', 'legislations', 'security-tips', 'tip-categories'];
        $admin = ['users', 'file-manager', 'file-system'];

        return [
            'admin' => ['admin', ['reports', ...$content, ...$admin], []],
            'responder' => ['responder', ['reports'], [...$content, ...$admin]],
            'editor' => ['editor', $content, ['reports', ...$admin]],
        ];
    }

    #[DataProvider('access')]
    public function test_each_role_opens_only_its_screens(string $role, array $allowed, array $denied): void
    {
        $this->actingAs(User::factory()->$role()->create());

        $this->get('/admin')->assertOk();

        foreach ($allowed as $screen) {
            $this->assertSame(200, $this->get("/admin/$screen")->status(), $screen);
        }

        foreach ($denied as $screen) {
            $this->assertSame(403, $this->get("/admin/$screen")->status(), $screen);
        }
    }

    public function test_new_accounts_are_learners_without_panel_access(): void
    {
        $user = User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'secret', 'role' => 'admin']);

        $this->assertSame(UserRole::Learner, $user->role);
        $this->assertSame(UserRole::Learner, $user->fresh()->role);
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_only_admins_see_the_file_manager_sidebar(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get('/admin')->assertSeeLivewire('filemanager-sidebar');

        $this->actingAs(User::factory()->editor()->create());
        $this->get('/admin')->assertDontSeeLivewire('filemanager-sidebar');
    }

    public function test_admin_sets_roles_but_cannot_lock_themselves_out(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'B', 'email' => 'b@example.com', 'password' => 'secret123', 'role' => 'responder'])
            ->call('create')->assertHasNoFormErrors();
        $other = User::where('email', 'b@example.com')->sole();
        $this->assertSame(UserRole::Responder, $other->role);

        Livewire::test(EditUser::class, ['record' => $other->id])
            ->fillForm(['role' => 'editor'])->call('save')->assertHasNoFormErrors();
        $this->assertSame(UserRole::Editor, $other->fresh()->role);

        Livewire::test(EditUser::class, ['record' => $admin->id])
            ->assertFormFieldDisabled('role')
            ->set('data.role', 'learner')->call('save');
        $this->assertSame(UserRole::Admin, $admin->fresh()->role);

        Livewire::test(ListUsers::class)->callTableBulkAction('delete', [$admin, $other]);
        $this->assertModelExists($admin);
        $this->assertModelMissing($other);
    }

    public function test_role_can_be_set_from_the_command_line(): void
    {
        $user = User::factory()->create();

        $this->artisan('user:role', ['email' => $user->email, 'role' => 'boss'])->assertFailed();
        $this->artisan('user:role', ['email' => $user->email, 'role' => 'admin'])->assertSuccessful();

        $this->assertTrue($user->fresh()->isAdmin());
    }
}
