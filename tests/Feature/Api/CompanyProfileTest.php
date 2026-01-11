<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\CompanyProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CompanyProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_access_api_without_key(): void
    {
        $response = $this->getJson('/api/company-profile');

        $response->assertStatus(401)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Unauthorized. Invalid API Key.',
                 ]);
    }

    public function test_cannot_access_api_with_wrong_key(): void
    {
        $response = $this->getJson('/api/company-profile', [
            'X-API-KEY' => 'WRONG-KEY'
        ]);

        $response->assertStatus(401)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Unauthorized. Invalid API Key.',
                 ]);
    }

    public function test_can_access_api_with_valid_key(): void
    {
        // Create a record in the test database
        CompanyProfile::create([
            'name' => 'Test Company',
            'description' => 'Test Description',
            'address' => 'Test Address',
            'email' => 'test@example.com',
            'phone' => '12345678'
        ]);

        // Get the valid key from env or default
        $validKey = env('API_KEY', 'MY-SECRET-KEY-123');

        $response = $this->getJson('/api/company-profile', [
            'X-API-KEY' => $validKey
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'id',
                         'name',
                         'description',
                         'address',
                         'email',
                         'phone',
                         'created_at',
                         'updated_at'
                     ]
                 ])
                 ->assertJson([
                     'success' => true,
                     'data' => [
                         'name' => 'Test Company'
                     ]
                 ]);
    }
}
