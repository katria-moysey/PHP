<?php

use App\Http\Controllers\EloquentController;
use App\Http\Controllers\QueryBuilderController;
use App\Http\Controllers\RelationshipController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/raw-demo', function () {
    $results = [];

    DB::statement('CREATE TABLE IF NOT EXISTS log_entries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        message VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )');
    DB::unprepared("INSERT INTO log_entries (message) VALUES ('Raw demo started at " . now() . "')");
    $results['log_entries'] = DB::select('SELECT * FROM log_entries ORDER BY id DESC LIMIT 5');

    $results['members_age_over_25'] = DB::select(
        'SELECT * FROM members WHERE age > ? ORDER BY age DESC',
        [25]
    );
    $results['member_by_id'] = DB::select(
        'SELECT * FROM members WHERE id = :id',
        ['id' => 1]
    );
    DB::insert(
        'INSERT INTO members (name, email, age, sport_id, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
        ['Іван Тестовий', 'ivan.raw.' . time() . '@test.com', 22, 1, 1, now(), now()]
    );

    $affected = DB::update(
        'UPDATE members SET age = ? WHERE name = ?',
        [23, 'Іван Тестовий']
    );
    $results['updated_rows'] = $affected;

    $deleted = DB::delete(
        'DELETE FROM members WHERE name = ?',
        ['Іван Тестовий']
    );
    $results['deleted_rows'] = $deleted;

    try {
        DB::transaction(function () {
            $memberId = DB::table('members')->insertGetId([
                'name'       => 'Транзакційний Юзер',
                'email'      => 'transact.' . time() . '@example.com',
                'age'        => 30,
                'sport_id'   => 1,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $scheduleId = DB::table('schedules')->value('id');

            if ($scheduleId) {
                DB::table('attendances')->insert([
                    'member_id'   => $memberId,
                    'schedule_id' => $scheduleId,
                    'attended'    => false,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        });
        $results['transaction'] = 'success — member created and registered for training';
    } catch (\Exception $e) {
        $results['transaction'] = 'failed: ' . $e->getMessage();
    }

    return response()->json($results, 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
});


Route::prefix('qb')->group(function () {
    Route::get('/all',                  [QueryBuilderController::class, 'all']);
    Route::get('/filter',               [QueryBuilderController::class, 'filter']);
    Route::get('/selected-columns',     [QueryBuilderController::class, 'selectedColumns']);
    Route::get('/paginated',            [QueryBuilderController::class, 'paginated']);
    Route::get('/aggregates',           [QueryBuilderController::class, 'aggregates']);
    Route::get('/join-inner',           [QueryBuilderController::class, 'joinInner']);
    Route::get('/join-left',            [QueryBuilderController::class, 'joinLeft']);
    Route::get('/join-right',           [QueryBuilderController::class, 'joinRight']);
    Route::get('/insert-update-delete', [QueryBuilderController::class, 'insertUpdateDelete']);
});

Route::prefix('eq')->group(function () {
    Route::get('/index',           [EloquentController::class, 'index']);
    Route::get('/show/{id}',       [EloquentController::class, 'show']);
    Route::post('/store',          [EloquentController::class, 'store']);
    Route::put('/update/{id}',     [EloquentController::class, 'update']);
    Route::delete('/destroy/{id}', [EloquentController::class, 'destroy']);
    Route::get('/stats',           [EloquentController::class, 'stats']);
    Route::get('/big-data',        [EloquentController::class, 'bigData']);
});


Route::prefix('rel')->group(function () {
    Route::get('/coach-sport/{id}',                          [RelationshipController::class, 'coachWithSport']);
    Route::get('/sport-coaches/{id}',                        [RelationshipController::class, 'sportCoaches']);
    Route::get('/member-schedules/{id}',                     [RelationshipController::class, 'memberSchedules']);
    Route::get('/eager-loading',                             [RelationshipController::class, 'eagerLoading']);
    Route::get('/has-attendances',                           [RelationshipController::class, 'membersWithAttendances']);
    Route::get('/sport-filter/{sport_name}',                 [RelationshipController::class, 'membersBySportName']);
    Route::get('/with-count',                                [RelationshipController::class, 'withCount']);
    Route::get('/all-sports',                                [RelationshipController::class, 'allSportsWithData']);
    Route::post('/add-attendance/{member_id}/{schedule_id}', [RelationshipController::class, 'addAttendance']);
});
