<?php

namespace Database\Factories;

use App\Models\Coach;
use App\Models\Sport;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    public function definition(): array
    {
        $sport = Sport::inRandomOrder()->first() ?? Sport::factory()->create();
        $coach = Coach::where('sport_id', $sport->id)->inRandomOrder()->first()
                 ?? Coach::factory()->create(['sport_id' => $sport->id]);

        return [
            'sport_id'         => $sport->id,
            'coach_id'         => $coach->id,
            'start_time'       => $this->faker->dateTimeBetween('now', '+3 months'),
            'duration_minutes' => $this->faker->randomElement([45, 60, 90]),
            'location'         => 'Зал ' . $this->faker->randomElement(['A', 'B', 'C', 'D']),
            'max_participants' => $this->faker->numberBetween(10, 30),
            'is_cancelled'     => $this->faker->boolean(5),
        ];
    }
}
