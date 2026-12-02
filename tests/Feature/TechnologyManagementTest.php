<?php

namespace Tests\Feature;

use App\Filament\Resources\Technologies\Pages\CreateTechnology;
use App\Filament\Resources\Technologies\Pages\EditTechnology;
use App\Filament\Resources\Technologies\Pages\ListTechnologies;
use App\Models\Portofolio;
use App\Models\Technology;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TechnologyManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_guest_is_redirected_from_technologies_admin_page(): void
    {
        $response = $this->get('/admin/technologies');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_creates_technology_and_public_pages_render_its_badge_and_icon(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);

        Livewire::test(CreateTechnology::class)
            ->fillForm([
                'name' => 'Vue.js',
                'slug' => 'vuejs',
                'category' => 'frontend',
                'badge_color' => 'emerald',
                'iconify_icon' => 'logos:vue',
                'invert_on_dark' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ])
            ->call('create')
            ->assertNotified()
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('technologies', [
            'name' => 'Vue.js',
            'slug' => 'vuejs',
            'category' => 'frontend',
            'iconify_icon' => 'logos:vue',
        ]);

        $project = Portofolio::create([
            'name' => 'Dashboard ERP Manufaktur',
            'slug' => 'dashboard-erp-manufaktur',
            'tumbnail' => 'tumbnail/erp.webp',
            'technologies' => ['vuejs'],
            'image' => ['portofolio/erp-1.webp'],
            'create_date' => '2026-10-12',
            'description' => 'Sistem ERP modern berbasis komponen reaktif.',
        ]);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('Vue.js');
        $homeResponse->assertSee('logos:vue');

        $catalogResponse = $this->get(route('project'));
        $catalogResponse->assertOk();
        $catalogResponse->assertSee('Vue.js');

        $detailResponse = $this->get(route('project.show', $project->slug));
        $detailResponse->assertOk();
        $detailResponse->assertSee('Vue.js');
        $detailResponse->assertSee('logos:vue');
    }

    public function test_admin_updates_and_deletes_technology_in_filament(): void
    {
        $admin = User::factory()->create();
        $technology = Technology::factory()->create([
            'name' => 'PostgreSQL',
            'slug' => 'postgresql',
            'category' => 'database',
            'is_featured' => true,
        ]);
        $this->actingAs($admin);

        Livewire::test(EditTechnology::class, ['record' => $technology->id])
            ->fillForm([
                'name' => 'PostgreSQL Cloud',
                'is_featured' => false,
            ])
            ->call('save')
            ->assertNotified()
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('technologies', [
            'id' => $technology->id,
            'name' => 'PostgreSQL Cloud',
            'slug' => 'postgresql',
            'is_featured' => false,
        ]);

        Livewire::test(EditTechnology::class, ['record' => $technology->id])
            ->callAction(DeleteAction::class)
            ->assertNotified();

        $this->assertModelMissing($technology);
    }

    public function test_sync_defaults_action_seeds_catalog_without_overwriting_existing_edits(): void
    {
        $admin = User::factory()->create();
        Technology::factory()->create([
            'name' => 'Laravel Custom Label',
            'slug' => 'laravel',
            'category' => 'backend',
        ]);
        $this->actingAs($admin);

        Livewire::test(ListTechnologies::class)
            ->callAction('syncDefaults')
            ->assertNotified();

        $this->assertSame(count(Technology::defaultCatalog()), Technology::count());
        $this->assertDatabaseHas('technologies', [
            'slug' => 'laravel',
            'name' => 'Laravel Custom Label',
        ]);
    }

    public function test_inactive_and_unfeatured_flags_control_marquee_and_portfolio_options(): void
    {
        Technology::factory()->create([
            'name' => 'Go Fiber',
            'slug' => 'gofiber',
            'is_active' => true,
            'is_featured' => true,
            'sort_order' => 1,
        ]);
        Technology::factory()->create([
            'name' => 'Redis Cache',
            'slug' => 'redis',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 2,
        ]);
        Technology::factory()->create([
            'name' => 'jQuery Legacy',
            'slug' => 'jquery',
            'is_active' => false,
            'is_featured' => true,
            'sort_order' => 3,
        ]);

        $homeResponse = $this->get(route('home'));

        $homeResponse->assertOk();
        $homeResponse->assertSee('Go Fiber');
        $homeResponse->assertDontSee('Redis Cache');
        $homeResponse->assertDontSee('jQuery Legacy');

        $newOptions = Technology::portfolioOptions();
        $this->assertArrayHasKey('gofiber', $newOptions);
        $this->assertArrayHasKey('redis', $newOptions);
        $this->assertArrayNotHasKey('jquery', $newOptions);

        $existingOptions = Technology::portfolioOptions(['jquery']);
        $this->assertArrayHasKey('jquery', $existingOptions);
    }
}
