<?php

namespace Database\Seeders;

use App\Models\Sport;
use App\Models\Coach;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\Attendance;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Спорти
        $sports = Sport::insert([
            ['name' => 'Футбол',     'description' => 'Командний вид спорту',    'is_active' => true,  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Плавання',   'description' => 'Водний вид спорту',       'is_active' => true,  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Бокс',       'description' => 'Бойове мистецтво',        'is_active' => true,  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Йога',       'description' => 'Оздоровча гімнастика',    'is_active' => true,  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Баскетбол',  'description' => 'Командний вид спорту',    'is_active' => false, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $sportIds = Sport::pluck('id')->toArray();

        // 2. Тренери
        $coachData = [
            ['sport_id' => $sportIds[0], 'name' => 'Олексій Коваль',    'email' => 'koval@club.ua',    'phone' => '+380501111111', 'experience_years' => 10, 'is_active' => true],
            ['sport_id' => $sportIds[1], 'name' => 'Марина Петрова',    'email' => 'petrova@club.ua',  'phone' => '+380502222222', 'experience_years' => 7,  'is_active' => true],
            ['sport_id' => $sportIds[2], 'name' => 'Дмитро Сірко',      'email' => 'sirko@club.ua',    'phone' => '+380503333333', 'experience_years' => 15, 'is_active' => true],
            ['sport_id' => $sportIds[3], 'name' => 'Аліна Бондаренко',  'email' => 'bondar@club.ua',   'phone' => '+380504444444', 'experience_years' => 5,  'is_active' => true],
            ['sport_id' => $sportIds[0], 'name' => 'Ігор Мельник',      'email' => 'melnyk@club.ua',   'phone' => null,            'experience_years' => 3,  'is_active' => false],
        ];
        foreach ($coachData as &$c) {
            $c['created_at'] = now(); $c['updated_at'] = now();
        }
        Coach::insert($coachData);
        $coaches = Coach::where('is_active', true)->get();

        // 3. Члени клубу
        $memberData = [
            ['sport_id' => $sportIds[0], 'name' => 'Іван Шевченко',   'email' => 'shevchenko@mail.ua', 'age' => 25, 'is_active' => true,  'joined_at' => '2023-01-15'],
            ['sport_id' => $sportIds[1], 'name' => 'Олена Іваненко',  'email' => 'ivanenko@mail.ua',   'age' => 30, 'is_active' => true,  'joined_at' => '2023-03-01'],
            ['sport_id' => $sportIds[2], 'name' => 'Сергій Лисенко',  'email' => 'lysenko@mail.ua',    'age' => 22, 'is_active' => true,  'joined_at' => '2023-06-10'],
            ['sport_id' => $sportIds[3], 'name' => 'Тетяна Кравець',  'email' => 'kravets@mail.ua',    'age' => 35, 'is_active' => true,  'joined_at' => '2023-09-20'],
            ['sport_id' => $sportIds[0], 'name' => 'Андрій Ткач',     'email' => 'tkach@mail.ua',      'age' => 28, 'is_active' => false, 'joined_at' => '2022-11-05'],
            ['sport_id' => $sportIds[1], 'name' => 'Наталія Гриценко','email' => 'grytsenko@mail.ua',  'age' => 27, 'is_active' => true,  'joined_at' => '2024-01-01'],
        ];
        foreach ($memberData as &$m) {
            $m['created_at'] = now(); $m['updated_at'] = now();
        }
        Member::insert($memberData);
        $members = Member::where('is_active', true)->get();

        // 4. Розклад
        $scheduleData = [];
        foreach ($coaches as $i => $coach) {
            $scheduleData[] = [
                'sport_id'         => $coach->sport_id,
                'coach_id'         => $coach->id,
                'start_time'       => now()->addDays($i)->setTime(10, 0),
                'duration_minutes' => 60,
                'location'         => 'Зал №' . ($i + 1),
                'max_participants' => 15,
                'created_at'       => now(),
                'updated_at'       => now(),
            ];
            $scheduleData[] = [
                'sport_id'         => $coach->sport_id,
                'coach_id'         => $coach->id,
                'start_time'       => now()->addDays($i)->setTime(14, 0),
                'duration_minutes' => 90,
                'location'         => 'Зал №' . ($i + 1),
                'max_participants' => 20,
                'created_at'       => now(),
                'updated_at'       => now(),
            ];
        }
        Schedule::insert($scheduleData);
        $schedules = Schedule::all();

        // 5. Відвідування
        $attendanceData = [];
        foreach ($members->take(4) as $member) {
            foreach ($schedules->take(3) as $schedule) {
                $attendanceData[] = [
                    'schedule_id' => $schedule->id,
                    'member_id'   => $member->id,
                    'attended'    => rand(0, 1),
                    'notes'       => null,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ];
            }
        }
        Attendance::insert($attendanceData);

        $this->command->info('✅ Seeded: ' . Sport::count() . ' sports, ' . Coach::count() . ' coaches, ' . Member::count() . ' members, ' . Schedule::count() . ' schedules, ' . Attendance::count() . ' attendances');
    }
}
