<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        DB::table('rooms')->insert([
            ['title' => 'Аудитория', 'description' => 'Классическая конференц-аудитория с проектором и посадочными местами.', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Коворкинг', 'description' => 'Открытое пространство для командной работы, воркшопов и нетворкинга.', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Кинозал', 'description' => 'Большой зал с профессиональным экраном и звуком для пленарных выступлений.', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
