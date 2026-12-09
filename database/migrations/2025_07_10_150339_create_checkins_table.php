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
        Schema::create('checkins', function (Blueprint $table) {
            $table->id();
            $table->string('student_id', 16);
            $table->unsignedBigInteger('activity_id');
            $table->timestamp('checked_in_at')->nullable();
            $table->foreignId('form_id')->nullable()->constrained('form')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('evaluation_id')->nullable()->constrained('evaluate')->onUpdate('cascade')->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
            $table->foreign('student_id')->references('studentcode')->on('student_abroad')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('activity_id')->references('id')->on('activities')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checkins');
    }
};
