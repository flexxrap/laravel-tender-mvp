<?php

namespace Database\Factories;

use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OfferFactory extends Factory
{
    public function definition(): array
    {
        return [
            'procurement_request_id' => ProcurementRequest::factory(),
            'supplier_id' => User::factory()->state(['role' => 'supplier']),
            'price' => fake()->randomFloat(2, 500, 50000),
            'comment' => fake()->sentence(),
            'status' => 'pending',
        ];
    }
}
