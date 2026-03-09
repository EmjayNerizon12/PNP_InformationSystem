<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personnel_training', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_id')->constrained('personnel', 'personnel_id')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses', 'course_id');
            $table->date('completion_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnel_training');
    }
};
