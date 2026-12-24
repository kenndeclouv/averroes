<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('commitment_id')->constrained('student_fee_commitments')->cascadeOnDelete();
            $table->enum('category', ['initial', 'reregistration', 'monthly']);
            $table->string('label');
            $table->unsignedTinyInteger('year_level')->default(1);
            $table->date('period_date')->nullable();
            $table->unsignedBigInteger('amount_due')->default(0);
            $table->unsignedBigInteger('amount_paid')->default(0);
            $table->date('paid_at')->nullable();
            $table->string('proof_file')->nullable();
            $table->enum('source', ['admin', 'parent'])->default('admin');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'category', 'year_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_fee_payments');
    }
};
