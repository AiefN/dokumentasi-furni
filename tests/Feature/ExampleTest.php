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
}
