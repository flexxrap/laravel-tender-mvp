<?php

namespace Tests\Feature;

use App\Models\Offer;
use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OfferTest extends TestCase
{
    use RefreshDatabase;

    private function supplier(): User
    {
        return User::factory()->create(['role' => 'supplier']);
    }

    public function test_supplier_can_submit_offer(): void
    {
        $request = ProcurementRequest::factory()->create();
        $supplier = $this->supplier();

        $this->actingAs($supplier)->post("/requests/{$request->id}/offers", [
            'price' => '19999.99',
            'comment' => 'Delivery in two weeks',
        ])->assertRedirect("/requests/{$request->id}");

        $this->assertDatabaseHas('offers', [
            'procurement_request_id' => $request->id,
            'supplier_id' => $supplier->id,
            'status' => 'pending',
        ]);
    }

    public function test_supplier_cannot_offer_on_closed_request(): void
    {
        $request = ProcurementRequest::factory()->closed()->create();

        $this->actingAs($this->supplier())->post("/requests/{$request->id}/offers", [
            'price' => '100.00',
        ])->assertForbidden();

        $this->assertDatabaseCount('offers', 0);
    }

    public function test_client_cannot_submit_offer(): void
    {
        $request = ProcurementRequest::factory()->create();

        $this->actingAs($request->client->user)->post("/requests/{$request->id}/offers", [
            'price' => '100.00',
        ])->assertForbidden();
    }

    public function test_client_can_accept_offer_and_others_are_rejected(): void
    {
        $request = ProcurementRequest::factory()->create();
        $accepted = Offer::factory()->create(['procurement_request_id' => $request->id]);
        $competing = Offer::factory()->create(['procurement_request_id' => $request->id]);

        $this->actingAs($request->client->user)
            ->patch("/offers/{$accepted->id}/accept")
            ->assertRedirect("/requests/{$request->id}");

        $this->assertEquals('accepted', $accepted->fresh()->status);
        $this->assertEquals('rejected', $competing->fresh()->status);
        $this->assertEquals('closed', $request->fresh()->status);
    }

    public function test_client_can_reject_offer(): void
    {
        $request = ProcurementRequest::factory()->create();
        $offer = Offer::factory()->create(['procurement_request_id' => $request->id]);

        $this->actingAs($request->client->user)
            ->patch("/offers/{$offer->id}/reject")
            ->assertRedirect("/requests/{$request->id}");

        $this->assertEquals('rejected', $offer->fresh()->status);
        $this->assertEquals('open', $request->fresh()->status);
    }

    public function test_supplier_cannot_accept_offer(): void
    {
        $offer = Offer::factory()->create();

        $this->actingAs($this->supplier())
            ->patch("/offers/{$offer->id}/accept")
            ->assertForbidden();

        $this->assertEquals('pending', $offer->fresh()->status);
    }

    public function test_other_client_cannot_accept_offer(): void
    {
        $offer = Offer::factory()->create();
        $stranger = ProcurementRequest::factory()->create();

        $this->actingAs($stranger->client->user)
            ->patch("/offers/{$offer->id}/accept")
            ->assertForbidden();
    }
}
