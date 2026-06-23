<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Coach;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\Sport;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sports = [
            ['name' => 'Футбол',     'description' => 'Командна гра з м\'ячем',          'is_active' => true],
            ['name' => 'Баскетбол',  'description' => 'Командна гра з кошиком',           'is_active' => true],
            ['name' => 'Волейбол',   'description' => 'Гра через сітку',                  'is_active' => true],
            ['name' => 'Плавання',   'description' => 'Водний вид спорту',                'is_active' => true],
            ['name' => 'Йога',       'description' => 'Оздоровча практика та розтяжка',   'is_active' => true],
        ];
        foreach ($sports as $s) {
            Sport::firstOrCreate(['name' => $s['name']], $s);
        }

        Coach::factory(10)->create();

        Member::factory(50)->create();

        Schedule::factory(30)->create();

        $scheduleIds = Schedule::pluck('id')->toArray();
        $memberIds   = Member::pluck('id')->toArray();

        $pairs = [];
        $count = 0;
        $maxAttempts = 2000;
        $attempts = 0;

        while ($count < 200 && $attempts < $maxAttempts) {
            $attempts++;
            $mid = $memberIds[array_rand($memberIds)];
            $sid = $scheduleIds[array_rand($scheduleIds)];
            $key = "{$mid}-{$sid}";

            if (!isset($pairs[$key])) {
                $pairs[$key] = true;
                Attendance::create([
                    'member_id'   => $mid,
                    'schedule_id' => $sid,
                    'attended'    => fake()->boolean(75),
                    'notes'       => fake()->optional(0.3)->sentence(),
                ]);
                $count++;
            }
        }

        $this->command->info("Seeded: 5 sports, 10 coaches, 50 members, 30 schedules, {$count} attendances.");
    }
}
