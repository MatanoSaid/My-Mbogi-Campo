<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attendee>
 */
class AttendeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->unique()->phoneNumber(),
            'avatar' => null,
            'organization' => fake()->company(),
            'job_title' => fake()->jobTitle(),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'age' => fake()->numberBetween(18, 65),
            'event_id' => \App\Models\Event::factory(),
            'member_id' => \App\Models\Member::factory(),
            'ticket_type' => fake()->randomElement(['regular', 'vip', 'student', 'early_bird']),
            'ticket_price' => fake()->numberBetween(1000, 10000),
            'registration_date' => fake()->dateTimeBetween('-1 year', 'now'),
            'status' => fake()->randomElement(['confirmed', 'pending', 'cancelled']),
            'notes' => fake()->paragraph(),
            'interests' => fake()->randomElements(['Technology', 'Business', 'Marketing', 'Design', 'Finance'], rand(1, 3)),
            'dietary_restrictions' => fake()->randomElement([null, 'Vegetarian', 'Vegan', 'Gluten-free', 'Dairy-free']),
            'requires_accommodation' => fake()->boolean(),
            'newsletter_subscription' => fake()->boolean(80),
            'is_active' => true,
        ];
    }
}