<?php

namespace Tests\Feature;

use App\Filament\Resources\SecurityTipResource\Pages\CreateSecurityTip;
use App\Filament\Resources\SecurityTipResource\Pages\EditSecurityTip;
use App\Filament\Widgets\DashboardStats;
use App\Models\SecurityTip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SecurityTipPublishingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->editor()->create());
    }

    private function tip(string $slug, bool $published): SecurityTip
    {
        Storage::disk('public')->put('images/tip.jpg', 'image');

        return SecurityTip::create([
            'title' => "Tip $slug",
            'slug' => $slug,
            'content' => "Body of $slug",
            'image' => 'images/tip.jpg',
            'is_published' => $published,
        ]);
    }

    private function createInPanel(string $slug, bool $published): void
    {
        Livewire::test(CreateSecurityTip::class)
            ->fillForm([
                'title' => "Tip $slug",
                'slug' => $slug,
                'content' => "Body of $slug",
                'is_published' => $published ? '1' : '0', // what the buttons submit
                'image' => UploadedFile::fake()->image('tip.jpg', 400, 300),
            ])
            ->call('create')
            ->assertHasNoFormErrors();
    }

    private function assertTipIsPublic(string $slug): void
    {
        $this->get(route('home'))->assertOk()->assertSee("Tip $slug");
        $this->get(route('security_tips'))->assertOk()->assertSee("Tip $slug");
        $this->get(route('show_tip', $slug))->assertOk()->assertSee("Body of $slug");
    }

    private function assertTipIsHidden(string $slug): void
    {
        $this->get(route('home'))->assertOk()->assertDontSee("Tip $slug");
        $this->get(route('security_tips'))->assertOk()->assertDontSee("Tip $slug");
        $this->get(route('show_tip', $slug))->assertDontSee("Body of $slug");
    }

    public function test_tip_published_in_the_panel_appears_on_the_public_site(): void
    {
        $this->createInPanel('published-tip', true);

        $this->assertTipIsPublic('published-tip');
    }

    public function test_tip_saved_as_draft_in_the_panel_stays_off_the_public_site(): void
    {
        $this->createInPanel('draft-tip', false);

        $this->assertDatabaseHas('security_tips', ['slug' => 'draft-tip', 'is_published' => false]);
        $this->assertTipIsHidden('draft-tip');
    }

    public function test_existing_tip_keeps_its_state_when_edited_and_can_be_switched(): void
    {
        $tip = $this->tip('existing-tip', true);

        Livewire::test(EditSecurityTip::class, ['record' => $tip->id])
            ->fillForm(['content' => 'Body of existing-tip, revised'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertTipIsPublic('existing-tip');

        Livewire::test(EditSecurityTip::class, ['record' => $tip->id])
            ->fillForm(['is_published' => '0'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertTipIsHidden('existing-tip');

        // Saving a draft without touching the state keeps it a draft
        Livewire::test(EditSecurityTip::class, ['record' => $tip->id])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertTipIsHidden('existing-tip');

        Livewire::test(EditSecurityTip::class, ['record' => $tip->id])
            ->fillForm(['is_published' => '1'])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertTipIsPublic('existing-tip');
    }

    public function test_new_tip_is_a_draft_unless_published(): void
    {
        Livewire::test(CreateSecurityTip::class)
            ->fillForm([
                'title' => 'Tip untouched',
                'slug' => 'untouched',
                'content' => 'Body of untouched',
                'image' => UploadedFile::fake()->image('tip.jpg', 400, 300),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertTipIsHidden('untouched');
    }

    public function test_tip_page_lists_only_published_related_tips(): void
    {
        $this->tip('main', true);
        $this->tip('other-published', true);
        $this->tip('other-draft', false);

        $this->get(route('show_tip', 'main'))
            ->assertOk()
            ->assertSee('Tip other-published')
            ->assertDontSee('Tip other-draft');
    }

    public function test_dashboard_users_card_counts_users(): void
    {
        User::factory()->count(2)->create();
        $this->tip('draft', false);

        $cards = (fn () => $this->getCards())->call(new DashboardStats);
        $values = collect($cards)->mapWithKeys(fn ($card) => [$card->getLabel() => $card->getValue()]);

        $this->assertSame(3, $values['المستخدمين']);
        $this->assertSame(1, $values['النصائح غير المنشورة']);
    }
}
