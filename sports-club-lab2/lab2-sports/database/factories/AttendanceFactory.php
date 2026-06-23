<?php

namespace Database\Factories;

use App\Models\Member;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'member_id'   => Member::inRandomOrder()->first()?->id ?? Member::factory(),
            'schedule_id' => Schedule::inRandomOrder()->first()?->id ?? Schedule::factory(),
            'attended'    => $this->faker->boolean(75),
            'notes'       => $this->faker->optional(0.3)->sentence(),
        ];
    }
}
