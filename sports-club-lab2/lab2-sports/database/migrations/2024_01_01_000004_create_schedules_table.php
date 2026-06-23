<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sport_id')->constrained()->cascadeOnDelete();
            $table->foreignId('coach_id')->constrained()->cascadeOnDelete();
            $table->dateTime('start_time');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->string('location', 150)->nullable();
            $table->unsignedSmallInteger('max_participants')->default(20);
            $table->boolean('is_cancelled')->default(false);
            $table->timestamps();
            $table->index(['sport_id', 'coach_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
