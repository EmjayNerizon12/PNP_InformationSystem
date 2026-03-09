<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personnel_employment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_id')->constrained('personnel', 'personnel_id')->cascadeOnDelete();
            $table->foreignId('rank_id')->constrained('ranks', 'rank_id');
            $table->string('badge_no')->nullable();
            $table->string('payslip_account')->nullable();
            $table->date('date_entered_service')->nullable();
            $table->date('last_promotion_date')->nullable();
            $table->date('highest_mandatory_training_date')->nullable();
            $table->foreignId('eligibility_id')->nullable()->constrained('eligibility_types', 'eligibility_id')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnel_employment');
    }
};
