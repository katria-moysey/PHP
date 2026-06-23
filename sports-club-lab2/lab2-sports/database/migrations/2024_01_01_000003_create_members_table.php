<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sport_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('email', 150)->unique();
            $table->unsignedTinyInteger('age')->nullable();
            $table->string('phone', 20)->nullable();
            $table->date('joined_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['sport_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
