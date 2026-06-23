<?php

namespace Database\Factories;

use App\Models\Sport;
use Illuminate\Database\Eloquent\Factories\Factory;

class CoachFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sport_id'         => Sport::inRandomOrder()->first()?->id ?? Sport::factory(),
            'name'             => $this->faker->name(),
            'email'            => $this->faker->unique()->safeEmail(),
            'phone'            => $this->faker->phoneNumber(),
            'experience_years' => $this->faker->numberBetween(1, 25),
            'is_active'        => true,
        ];
    }
}
