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
        Schema::create('otcheckin', function (Blueprint $table) {
            $table->id();
            $table->string('student_id', 16);
            $table->unsignedBigInteger('activity_id');
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('checked_out_at')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
            $table->foreign('student_id')->references('studentcode')->on('student_abroad')->onDelete('cascade');
            $table->foreign('activity_id')->references('id')->on('otactivities')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otcheckin');
    }
};
