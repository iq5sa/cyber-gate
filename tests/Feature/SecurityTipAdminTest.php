<?php

namespace Tests\Feature;

use App\Filament\Resources\SecurityTipResource\Pages\CreateSecurityTip;
use App\Filament\Resources\TipCategoryResource\Pages\CreateTipCategory;
use App\Filament\Resources\TipCategoryResource\Pages\EditTipCategory;
use App\Jobs\GenerateVideoThumbnail;
use App\Models\SecurityTip;
use App\Models\TipCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityTipAdminTest extends TestCase
{
    use RefreshDatabase;

    private function tip(array $attributes = []): SecurityTip
    {
        return SecurityTip::create($attributes + [
            'title' => 'Tip',
            'slug' => 'tip',
            'content' => 'Body',
            'image' => 'images/tip.jpg',
            'is_published' => true,
        ]);
    }

    public function test_missing_and_draft_tips_return_404(): void
    {
        $this->tip(['slug' => 'draft', 'is_published' => false]);

        $this->get(route('show_tip', 'missing'))->assertNotFound()->assertSee('الصفحة غير موجودة');
        $this->get(route('show_tip', 'draft'))->assertNotFound();
    }

    public function test_tip_content_is_shown_without_scripts(): void
    {
        $this->tip(['content' => "**Bold**\n\n<img src=\"x\" onerror=\"evil()\">\n\n<script>tipScript()</script>"]);

        $this->get(route('show_tip', 'tip'))
            ->assertOk()
            ->assertSee('<strong>Bold</strong>', false)
            ->assertDontSee('evil()', false)
            ->assertDontSee('<script>tipScript', false);
    }

    public function test_duplicate_tip_slug_is_a_form_error(): void
    {
        Storage::fake('public');
        $this->tip();

        Livewire::actingAs(User::factory()->editor()->create())
            ->test(CreateSecurityTip::class)
            ->fillForm([
                'title' => 'Another',
                'slug' => 'tip',
                'content' => 'Body',
                'image' => UploadedFile::fake()->image('tip.jpg', 400, 300),
            ])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }

    public function test_tip_category_can_be_created_and_edited_in_the_panel(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        Livewire::test(CreateTipCategory::class)
            ->fillForm(['name' => 'Phishing', 'slug' => 'phishing'])
            ->call('create')
            ->assertHasNoFormErrors();

        $category = TipCategory::sole();
        $this->assertSame('phishing', $category->slug);

        Livewire::test(EditTipCategory::class, ['record' => $category->id])
            ->fillForm(['name' => 'Email phishing'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertSame('Email phishing', $category->refresh()->name);
    }

    public function test_tip_category_lists_its_tips(): void
    {
        $category = TipCategory::forceCreate(['name' => 'Phishing', 'slug' => 'phishing']);
        $tip = $this->tip(['category_id' => $category->id]);

        $this->assertTrue($category->tips()->sole()->is($tip));
    }

    public function test_replacing_a_tip_video_makes_a_new_poster(): void
    {
        Queue::fake();
        $tip = $this->tip(['video_path' => 'videos/old.mp4', 'video_poster' => 'posters/old.jpg']);
        Queue::assertNothingPushed();

        $tip->update(['title' => 'Renamed']);
        $this->assertSame('posters/old.jpg', $tip->video_poster);
        Queue::assertNothingPushed();

        $tip->update(['video_path' => 'videos/new.mp4']);
        $this->assertNull($tip->refresh()->video_poster);
        Queue::assertPushed(GenerateVideoThumbnail::class, 1);
    }

    public function test_sql_file_can_be_imported(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'sql');
        file_put_contents($path, "insert into tip_categories (name, slug) values ('Imported', 'imported');");

        try {
            $this->artisan('db:import-sql', ['path' => $path])->assertSuccessful();
        } finally {
            unlink($path);
        }

        $this->assertDatabaseHas('tip_categories', ['slug' => 'imported']);
    }
}
