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
        Schema::create('timer_presets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
            
            $table->string('name'); // Untuk nama custom preset
            $table->integer('work_duration')->default(25); // Durasi kerja/fokus (menit)
            $table->integer('short_break')->default(5); // Durasi istirahat pendek (menit)
            $table->integer('long_break')->default(15); // Durasi istirahat panjang (menit)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timer_presets');
    }
};
