<?php

namespace Tests\Feature;

use App\Models\Entity;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EntityTest extends TestCase
{
    use DatabaseTransactions;

    public function test_entity_uses_history_when_master_data_is_empty(): void
    {
        $user = User::create([
            'name' => 'Test Sales',
            'email' => 'sales@test.com',
            'password' => 'password123',
            'role' => 'SALES',
        ]);

        $historyEntity = Entity::create([
            'name' => 'History Entity',
            'type' => 'Company',
            'segment' => 'B2B',
            'region' => 'Jakarta',
            'source' => 'HISTORY',
        ]);

        Entity::create([
            'name' => 'Master Entity',
            'type' => 'Government',
            'segment' => 'B2G',
            'region' => 'Bandung',
            'source' => 'MASTER',
        ]);

        $response = $this
            ->actingAs($user)
            ->getJson('/api/entities?segment=B2B');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $historyEntity->id)
            ->assertJsonPath('data.0.name', 'History Entity');
    }
}
