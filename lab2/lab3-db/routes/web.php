<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/raw-demo', function () {
    DB::statement("
        CREATE TABLE IF NOT EXISTS log_entries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            message TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    DB::unprepared("
        INSERT INTO log_entries (message)
        VALUES ('Raw demo started')
    ");

    $rows = DB::select(
        'SELECT * FROM log_entries WHERE id > ? ORDER BY id DESC',
        [0]
    );

    $one = DB::select(
        'SELECT * FROM log_entries WHERE id = :id',
        ['id' => 1]
    );

    DB::insert(
        'INSERT INTO log_entries (message, created_at) VALUES (?, CURRENT_TIMESTAMP)',
        ['New log entry']
    );

    $affected = DB::update(
        'UPDATE log_entries SET message = ? WHERE id = ?',
        ['Updated log entry', 1]
    );

    $deleted = DB::delete(
        'DELETE FROM log_entries WHERE id > ?',
        [100]
    );

    DB::transaction(function () {
        DB::insert(
            'INSERT INTO log_entries (message, created_at) VALUES (?, CURRENT_TIMESTAMP)',
            ['Transaction step 1']
        );

        DB::insert(
            'INSERT INTO log_entries (message, created_at) VALUES (?, CURRENT_TIMESTAMP)',
            ['Transaction step 2']
        );
    });

    return response()->json([
        'select_many' => $rows,
        'select_one' => $one,
        'updated_rows' => $affected,
        'deleted_rows' => $deleted,
        'message' => 'Raw SQL demo completed'
    ]);
});