<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_fee_commitments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->unsignedBigInteger('laundry_fee')->default(0);
            $table->unsignedBigInteger('initial_fee')->default(0);
            $table->unsignedBigInteger('monthly_spp_fee')->default(0);
            $table->unsignedBigInteger('reregistration_fee')->default(0);
            $table->date('start_period')->nullable();
            $table->unsignedTinyInteger('total_years')->default(3);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique('student_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_fee_commitments');
    }
};
