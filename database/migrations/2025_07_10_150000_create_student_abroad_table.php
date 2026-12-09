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
        Schema::create('student_abroad', function (Blueprint $table) {
            $table->id('StudentID');
            $table->text('studentcode')->unique();
            $table->string('prefix_th', 8);
            $table->string('prefix_en', 8);
            $table->string('firstname_th', 50);
            $table->string('firstname_en', 50);
            $table->string('lastname_th', 50);
            $table->string('lastname_en', 50);
            $table->string('facultyname_th', 50);
            $table->string('facultyname_en', 50);
            $table->string('programname_th', 255);
            $table->string('programname_en', 255);
            $table->string('mobile', 15)->nullable();
            $table->string('citizenid', 255); // ไม่ hash
            $table->boolean('is_admin')->default(false);
            $table->boolean('otuser')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_abroad');
    }
};
