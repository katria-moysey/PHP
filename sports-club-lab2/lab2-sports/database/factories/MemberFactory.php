<?php

namespace Database\Factories;

use App\Models\Sport;
use Illuminate\Database\Eloquent\Factories\Factory;

class MemberFactory extends Factory
{
    public function definition(): array
    {
        return [
            'sport_id'  => Sport::inRandomOrder()->first()?->id ?? Sport::factory(),
            'name'      => $this->faker->name(),
            'email'     => $this->faker->unique()->safeEmail(),
            'age'       => $this->faker->numberBetween(16, 60),
            'phone'     => $this->faker->phoneNumber(),
            'joined_at' => $this->faker->dateTimeBetween('-3 years', 'now'),
            'is_active' => $this->faker->boolean(85),
        ];
    }
}
