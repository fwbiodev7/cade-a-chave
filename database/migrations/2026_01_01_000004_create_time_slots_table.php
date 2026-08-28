<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->integer('period_number')->unique(); // 1 ao 13 (Manhã 1-5, Tarde 6-9, Noite 10-13)
            $table->string('label'); // Ex: "1º Horário (07:00 - 07:50)"
            $table->time('start_time'); // "07:00:00"
            $table->time('end_time');   // "07:50:00"
            $table->string('shift')->default('morning'); // 'morning', 'afternoon', 'night'
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_slots');
    }
};
