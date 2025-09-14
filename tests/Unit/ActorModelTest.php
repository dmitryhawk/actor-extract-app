<?php

namespace Tests\Unit;

use App\Models\Actor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActorModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test actor can be created with valid data
     */
    public function test_actor_can_be_created(): void
    {
        $actorData = [
            'email' => 'test@example.com',
            'description' => 'A talented actor from New York',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'address' => '123 Main St, New York, NY',
            'gender' => 'male',
            'height' => 180,
            'weight' => 75,
            'age' => 30,
        ];

        $actor = Actor::create($actorData);

        $this->assertInstanceOf(Actor::class, $actor);
        $this->assertEquals('test@example.com', $actor->email);
        $this->assertEquals('John', $actor->first_name);
        $this->assertEquals('Doe', $actor->last_name);
        $this->assertEquals('male', $actor->gender);
        $this->assertDatabaseHas('actors', [
            'email' => 'test@example.com',
            'first_name' => 'John'
        ]);
    }

    /**
     * Test actor email must be unique
     */
    public function test_actor_email_must_be_unique(): void
    {
        $actorData = [
            'email' => 'unique@example.com',
            'description' => 'First actor',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'address' => '123 Main St, New York, NY',
        ];

        // Create first actor
        Actor::create($actorData);

        // Try to create second actor with same email
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        $actorData['description'] = 'Second actor with different description';
        $actorData['first_name'] = 'Jane';
        Actor::create($actorData);
    }

    /**
     * Test actor description SHA256 is automatically generated
     */
    public function test_description_sha256_is_generated(): void
    {
        $actor = Actor::create([
            'email' => 'sha256test@example.com',
            'description' => 'Test description for SHA256',
            'first_name' => 'Test',
            'last_name' => 'User',
            'address' => '123 Test St',
        ]);

        // Refresh the model to get the auto-generated SHA256
        $actor->refresh();

        $this->assertNotNull($actor->description_sha256);
        
        // Verify SHA256 is correctly computed
        $expectedHash = hash('sha256', 'Test description for SHA256');
        $actualHash = bin2hex($actor->description_sha256);
        
        $this->assertEquals($expectedHash, $actualHash);
    }

    /**
     * Test fillable attributes
     */
    public function test_fillable_attributes(): void
    {
        $actor = new Actor();
        
        $expectedFillable = [
            'email',
            'description',
            'description_sha256',
            'first_name',
            'last_name',
            'address',
            'gender',
            'height',
            'weight',
            'age',
        ];

        $this->assertEquals($expectedFillable, $actor->getFillable());
    }
}
