<?php
// ============================================================
// МІГРАЦІЇ — Варіант 10: Спортивний клуб
// Розмістити у database/migrations/ з відповідними датами
// ============================================================

// ---- 2024_01_01_000001_create_sports_table.php ----
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sports', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('sports'); }
};

// ---- 2024_01_01_000002_create_coaches_table.php ----
return new class extends Migration {
    public function up(): void
    {
        Schema::create('coaches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sport_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();
            $table->unsignedSmallInteger('experience_years')->default(0);
            $table->text('bio')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('coaches'); }
};

// ---- 2024_01_01_000003_create_members_table.php ----
return new class extends Migration {
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sport_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('email')->unique();
            $table->string('phone', 20)->nullable();
            $table->unsignedSmallInteger('age')->nullable();
            $table->date('joined_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('members'); }
};

// ---- 2024_01_01_000004_create_schedules_table.php ----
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
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('schedules'); }
};

// ---- 2024_01_01_000005_create_attendances_table.php ----
return new class extends Migration {
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->boolean('attended')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['schedule_id', 'member_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('attendances'); }
};
