<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_position_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('score');
            $table->timestamps();

            $table->unique(['applicant_id', 'job_position_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marks');
    }
};
