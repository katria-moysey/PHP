<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SportFactory extends Factory
{
    public function definition(): array
    {
        static $sports = [
            'Футбол', 'Баскетбол', 'Волейбол', 'Теніс', 'Плавання',
            'Бокс', 'Йога', 'Кросфіт', 'Бадмінтон', 'Гімнастика',
        ];
        static $used = [];

        $available = array_diff($sports, $used);
        if (empty($available)) {
            $available = $sports;
            $used = [];
        }
        $name = $this->faker->randomElement($available);
        $used[] = $name;

        return [
            'name'        => $name,
            'description' => $this->faker->sentence(10),
            'is_active'   => $this->faker->boolean(90),
        ];
    }
}
