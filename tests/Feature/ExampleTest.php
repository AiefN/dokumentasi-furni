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

    public function test_documentation_includes_numbered_features_and_successful_test_results(): void
    {
        $response = $this->get('/');

        $response
            ->assertSee('selama 30 menit')
            ->assertSee('Laporan merangkum penjualan secara keseluruhan')
            ->assertSee('Tersedia')
            ->assertSee('Berhasil diuji')
            ->assertSee('email berisi nama, alamat email, serta pesan diterima Admin')
            ->assertSee('Navigasi dan Penjelajahan')
            ->assertSee('31 fitur')
            ->assertSee('documentation-groups', false)
            ->assertSee('documentation-feature-count', false)
            ->assertDontSee('ShopController')
            ->assertDontSee('/checkout')
            ->assertDontSee('.env')
            ->assertDontSee('DOC-001');
    }
}
