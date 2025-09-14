<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActorApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test API endpoint for prompt validation
     */
    public function test_get_prompt_validation_endpoint(): void
    {
        $response = $this->getJson('/api/actors/prompt-validation');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'message'
                ]
            ])
            ->assertJson([
                'success' => true,
                'message' => 'Success',
                'data' => [
                    'message' => 'text_prompt'
                ]
            ]);
    }

    /**
     * Test API endpoint returns correct content type
     */
    public function test_prompt_validation_returns_json(): void
    {
        $response = $this->getJson('/api/actors/prompt-validation');

        $response->assertStatus(200)
            ->assertHeader('content-type', 'application/json');
    }
}
