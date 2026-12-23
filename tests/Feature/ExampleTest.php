<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_overview_contains_the_primary_documentation_sections(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertViewIs('overview')
            ->assertSee('System Overview')
            ->assertSee('id="roles"', false)
            ->assertSee('id="documentation"', false)
            ->assertSee('id="permissions"', false)
            ->assertSee('Fitur Pelanggan')
            ->assertSee('Fitur Admin')
            ->assertSee('Fitur Super Admin')
            ->assertSee('id="super-admin-docs"', false)
            ->assertSee('Seluruh fitur Admin');
    }

    public function test_primary_navigation_points_to_existing_sections(): void
    {
        $response = $this->get('/');

        $response
            ->assertSee('href="#overview"', false)
            ->assertSee('href="#roles"', false)
            ->assertSee('href="#documentation"', false)
            ->assertSee('href="#permissions"', false);
    }

    public function test_documentation_includes_workflow_details_and_unverified_limits(): void
    {
        $response = $this->get('/');

        $response
            ->assertSee('selama 30 menit')
            ->assertSee('v_sales_report')
            ->assertSee('Perlu verifikasi')
            ->assertSee('hasil pemeriksaan inbox secara terpisah')
            ->assertSee('Halaman Publik &amp; Katalog Produk', false)
            ->assertSee('documentation-groups', false)
            ->assertSee('documentation-feature-count', false);
    }
}
