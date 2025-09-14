<?php

namespace Tests\Feature;

use App\Models\Actor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActorWebTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test actors index page loads successfully
     */
    public function test_actors_index_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertViewIs('actors.index')
            ->assertSee('Actors List');
    }

    /**
     * Test actors index page shows actors when they exist
     */
    public function test_actors_index_shows_actors(): void
    {
        // Create test actors
        Actor::create([
            'email' => 'john@example.com',
            'description' => 'A great actor from Hollywood',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'address' => '123 Hollywood Blvd, Los Angeles, CA',
            'gender' => 'male',
            'height' => 180,
            'age' => 35,
        ]);

        Actor::create([
            'email' => 'jane@example.com',
            'description' => 'A talented actress from New York',
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'address' => '456 Broadway, New York, NY',
            'gender' => 'female',
            'height' => 165,
            'age' => 28,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('John')
            ->assertSee('Jane')
            ->assertSee('123 Hollywood Blvd, Los Angeles, CA')
            ->assertSee('456 Broadway, New York, NY')
            ->assertSee('Male')
            ->assertSee('Female')
            ->assertSee('180 cm')
            ->assertSee('165 cm');
    }

    /**
     * Test actors index page shows empty state when no actors
     */
    public function test_actors_index_shows_empty_state(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('No actors found')
            ->assertSee('Add Actor');
    }

    /**
     * Test actors create page loads successfully
     */
    public function test_actors_create_page_loads(): void
    {
        $response = $this->get('/actors/create');

        $response->assertStatus(200)
            ->assertViewIs('actors.create')
            ->assertSee('Add New Actor')
            ->assertSee('Email')
            ->assertSee('Description')
            ->assertSee('Please include first name, last name, and address in your description.');
    }

    /**
     * Test actors create page has correct form elements
     */
    public function test_actors_create_has_form_elements(): void
    {
        $response = $this->get('/actors/create');

        $response->assertStatus(200)
            ->assertSee('name="email"', false)
            ->assertSee('name="description"', false)
            ->assertSee('type="email"', false)
            ->assertSee('Add Actor')
            ->assertSee('Cancel');
    }

    /**
     * Test actors resource routes are properly registered
     */
    public function test_actors_resource_routes_exist(): void
    {
        // Test index route
        $this->get('/')->assertStatus(200);
        
        // Test create route
        $this->get('/actors/create')->assertStatus(200);
    }
}
