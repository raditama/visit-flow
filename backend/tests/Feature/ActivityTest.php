<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Entity;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(): User
    {
        return User::create([
            'name' => 'Test Sales',
            'email' => 'sales@test.com',
            'password' => 'password123',
            'role' => 'SALES',
        ]);
    }

    private function createEntity(string $segment = 'B2G'): Entity
    {
        return Entity::create([
            'name' => 'Test Entity',
            'type' => 'Government',
            'segment' => $segment,
            'region' => 'Jakarta',
            'source' => 'MASTER',
        ]);
    }

    public function test_activities_require_authentication(): void
    {
        $response = $this->getJson('/api/activities');

        $response->assertUnauthorized();
    }

    public function test_user_can_get_activities_filtered_by_date(): void
    {
        $user = $this->createUser();
        $entity = $this->createEntity();

        $this->actingAs($user);

        Activity::create([
            'entity_id' => $entity->id,
            'sales_id' => $user->id,
            'segment' => 'B2G',
            'visit_date' => '2026-12-10',
            'status' => 'NOT_VISITED',
        ]);

        Activity::create([
            'entity_id' => $entity->id,
            'sales_id' => $user->id,
            'segment' => 'B2G',
            'visit_date' => '2026-12-15',
            'status' => 'NOT_VISITED',
        ]);

        $response = $this->getJson(
            '/api/activities?from=2026-12-10&to=2026-12-12'
        );

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.visitDate', '2026-12-10');
    }

    public function test_user_can_create_activity(): void
    {
        $user = $this->createUser();
        $entity = $this->createEntity();

        $this->actingAs($user);

        $response = $this->postJson('/api/activities', [
            'entityId' => $entity->id,
            'segment' => 'B2G',
            'visitDate' => '2026-12-20',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath(
                'message',
                'Visit plan berhasil ditambahkan.'
            );

        $this->assertDatabaseHas('activities', [
            'entity_id' => $entity->id,
            'sales_id' => $user->id,
            'segment' => 'B2G',
            'visit_date' => '2026-12-20',
            'status' => 'NOT_VISITED',
        ]);
    }

    public function test_activity_cannot_be_created_with_invalid_entity_id(): void
    {
        $user = $this->createUser();

        $this->actingAs($user);

        $response = $this->postJson('/api/activities', [
            'entityId' => 999999,
            'segment' => 'B2G',
            'visitDate' => '2026-12-20',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors('entityId');
    }

    public function test_activity_segment_must_match_entity_segment(): void
    {
        $user = $this->createUser();
        $entity = $this->createEntity('B2G');

        $this->actingAs($user);

        $response = $this->postJson('/api/activities', [
            'entityId' => $entity->id,
            'segment' => 'B2B',
            'visitDate' => '2026-12-20',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonPath(
                'message',
                'Segment tidak sesuai dengan entitas yang dipilih.'
            );

        $this->assertDatabaseMissing('activities', [
            'entity_id' => $entity->id,
            'sales_id' => $user->id,
        ]);
    }
}
