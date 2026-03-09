<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personnel_firearm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_id')->constrained('personnel', 'personnel_id')->cascadeOnDelete();
            $table->foreignId('firearm_id')->constrained('firearms', 'firearm_id');
            $table->string('serial_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnel_firearm');
    }
};
