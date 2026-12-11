<?php

namespace Database\Factories;

use App\Models\SellerApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SellerApplication>
 */
class SellerApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'applicant_name' => fake()->name(),
            'organization_name' => fake()->company(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+260'.fake()->numerify('#########'),
            'social_handle' => '@'.fake()->userName(),
            'event_description' => fake()->paragraph(),
            'status' => 'pending',
        ];
    }
}
