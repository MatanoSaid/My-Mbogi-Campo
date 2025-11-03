<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Revenue>
 */
class RevenueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => \App\Models\Event::factory(),
            'source_type' => fake()->randomElement(['ticket', 'sponsorship', 'merchandise', 'advertisement', 'other']),
            'amount' => fake()->numberBetween(1000, 50000),
            'revenue_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'payment_method' => fake()->randomElement(['cash', 'card', 'mobile_money', 'bank_transfer', 'cheque']),
            'status' => fake()->randomElement(['pending', 'confirmed', 'failed', 'refunded']),
            'member_id' => \App\Models\Member::factory(),
            'attendee_id' => \App\Models\Attendee::factory(),
            'reference_number' => fake()->unique()->numerify('REF-########'),
            'transaction_id' => fake()->unique()->numerify('TXN-########'),
            'description' => fake()->sentence(),
            'receipt' => null,
            'is_recurring' => fake()->boolean(20),
            'is_taxable' => fake()->boolean(90),
        ];
    }
}