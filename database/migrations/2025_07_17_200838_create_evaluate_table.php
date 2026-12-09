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
        Schema::create('evaluate', function (Blueprint $table) {
            $table->id();
            $table->string('studentcode', 16);
            $table->unsignedBigInteger('activity_id');
            $table->integer('rating1')->default(0);
            $table->integer('rating2')->default(0);
            $table->integer('rating3')->default(0);
            $table->integer('rating4')->default(0);
            $table->integer('rating5')->default(0);
            $table->integer('rating6')->default(0);
            $table->integer('rating7')->default(0);
            $table->integer('rating8')->default(0);
            $table->text('comment1')->nullable();
            $table->text('comment2')->nullable();
            $table->text('comment3')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
            $table->foreign('studentcode')->references('studentcode')->on('student_abroad')->onDelete('cascade');
            $table->foreign('activity_id')->references('id')->on('activities')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluate');
    }
};
