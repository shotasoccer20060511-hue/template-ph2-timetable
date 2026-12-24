<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timetable_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('day');       // 1=月 〜 5=金 (NOT NULL)
            $table->unsignedTinyInteger('period');    // 1〜6 (NOT NULL)
            $table->string('title');                  // 授業名 (NOT NULL)
            $table->string('room')->nullable();       // 教室名 (NULL許容)
            $table->timestamps();

            $table->unique(['day', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetable_entries');
    }
};