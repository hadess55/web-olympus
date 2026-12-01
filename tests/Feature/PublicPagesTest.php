<?php

namespace Tests\Feature;

use App\Models\Portofolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_portfolio_items_and_sections(): void
    {
        $project = Portofolio::create([
            'name' => 'Sistem Informasi Akademik Terpadu',
            'slug' => 'sistem-informasi-akademik',
            'tumbnail' => 'tumbnail/siakad.webp',
            'technologies' => ['laravel', 'tailwind', 'nextjs'],
            'image' => ['portofolio/screen-1.webp', 'portofolio/screen-2.webp'],
            'create_date' => '2026-05-15',
            'description' => 'Platform manajemen akademik modern dengan performa tinggi.',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee($project->name);
        $response->assertSee('Olympus Digital Studio');
    }

    public function test_project_catalog_and_detail_pages_render_correctly(): void
    {
        $primary = Portofolio::create([
            'name' => 'Portal E-Commerce Enterprise',
            'slug' => 'portal-ecommerce-enterprise',
            'tumbnail' => 'tumbnail/ecommerce.webp',
            'technologies' => ['laravel', 'react', 'tailwind'],
            'image' => ['portofolio/ec-1.webp'],
            'create_date' => '2026-06-20',
            'description' => 'Aplikasi e-commerce kustom dengan integrasi pembayaran otomatis.',
        ]);

        $secondary = Portofolio::create([
            'name' => 'Dashboard Analitik Logistik',
            'slug' => 'dashboard-analitik-logistik',
            'tumbnail' => 'tumbnail/logistik.webp',
            'technologies' => ['flutter', 'laravel'],
            'image' => ['portofolio/log-1.webp'],
            'create_date' => '2026-04-10',
            'description' => 'Monitoring armada secara realtime lintas kota.',
        ]);

        $catalogResponse = $this->get(route('project'));
        $catalogResponse->assertOk();
        $catalogResponse->assertSee($primary->name);
        $catalogResponse->assertSee($secondary->name);

        $detailResponse = $this->get(route('project.show', $primary->slug));
        $detailResponse->assertOk();
        $detailResponse->assertSee($primary->name);
        $detailResponse->assertSee($primary->description);
        $detailResponse->assertSee(route('project.show', $secondary->slug), false);
    }

    public function test_contact_form_validates_and_redirects_with_success_message(): void
    {
        $response = $this->from(route('home'))->post(route('contact.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@perusahaan.co.id',
            'subject' => 'Pembuatan Sistem Informasi',
            'message' => 'Kami ingin mendiskusikan pembuatan web app perusahaan.',
            'website' => '',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');
    }

    public function test_filament_admin_login_page_renders_with_olympus_branding(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('OLYMPUS');
    }
}
