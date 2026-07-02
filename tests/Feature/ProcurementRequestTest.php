<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcurementRequestTest extends TestCase
{
    use RefreshDatabase;

    private function client(): Client
    {
        return Client::factory()->create();
    }

    private function supplier(): User
    {
        return User::factory()->create(['role' => 'supplier']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/requests')->assertRedirect('/login');
    }

    public function test_client_can_create_request(): void
    {
        $client = $this->client();

        $response = $this->actingAs($client->user)->post('/requests', [
            'title' => 'Office chairs',
            'description' => 'Need 50 ergonomic chairs',
            'budget' => '25000.00',
            'deadline' => now()->addDays(10)->toDateString(),
        ]);

        $request = ProcurementRequest::first();
        $response->assertRedirect("/requests/{$request->id}");
        $this->assertEquals('Office chairs', $request->title);
        $this->assertEquals($client->id, $request->client_id);
        $this->assertEquals('open', $request->status);
    }

    public function test_supplier_cannot_create_request(): void
    {
        $this->actingAs($this->supplier())->post('/requests', [
            'title' => 'Sneaky request',
            'description' => 'Should not work',
            'deadline' => now()->addDays(10)->toDateString(),
        ])->assertForbidden();

        $this->assertDatabaseCount('procurement_requests', 0);
    }

    public function test_request_requires_future_deadline(): void
    {
        $client = $this->client();

        $this->actingAs($client->user)->post('/requests', [
            'title' => 'Late request',
            'description' => 'Deadline in the past',
            'deadline' => now()->subDay()->toDateString(),
        ])->assertSessionHasErrors('deadline');
    }

    public function test_supplier_sees_only_open_requests(): void
    {
        ProcurementRequest::factory()->create(['title' => 'Visible tender']);
        ProcurementRequest::factory()->closed()->create(['title' => 'Hidden tender']);

        $this->actingAs($this->supplier())
            ->get('/requests')
            ->assertOk()
            ->assertSee('Visible tender')
            ->assertDontSee('Hidden tender');
    }

    public function test_client_sees_only_own_requests(): void
    {
        $client = $this->client();
        ProcurementRequest::factory()->create([
            'client_id' => $client->id,
            'title' => 'My tender',
        ]);
        ProcurementRequest::factory()->create(['title' => 'Foreign tender']);

        $this->actingAs($client->user)
            ->get('/requests')
            ->assertOk()
            ->assertSee('My tender')
            ->assertDontSee('Foreign tender');
    }

    public function test_owner_can_update_request(): void
    {
        $request = ProcurementRequest::factory()->create();

        $this->actingAs($request->client->user)->put("/requests/{$request->id}", [
            'title' => 'Updated title',
            'description' => $request->description,
            'deadline' => $request->deadline->toDateString(),
            'status' => 'cancelled',
        ])->assertRedirect("/requests/{$request->id}");

        $request->refresh();
        $this->assertEquals('Updated title', $request->title);
        $this->assertEquals('cancelled', $request->status);
    }

    public function test_other_client_cannot_update_request(): void
    {
        $request = ProcurementRequest::factory()->create();
        $stranger = $this->client();

        $this->actingAs($stranger->user)->put("/requests/{$request->id}", [
            'title' => 'Hijacked',
            'description' => 'Nope',
            'deadline' => now()->addDays(5)->toDateString(),
        ])->assertForbidden();
    }

    public function test_owner_can_delete_request(): void
    {
        $request = ProcurementRequest::factory()->create();

        $this->actingAs($request->client->user)
            ->delete("/requests/{$request->id}")
            ->assertRedirect('/requests');

        $this->assertDatabaseCount('procurement_requests', 0);
    }
}
