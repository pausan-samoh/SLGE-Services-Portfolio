<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('slge_executives', function (Blueprint $table) {
            // AERIS role system merged into executives
            $table->string('user_code', 50)->nullable()->after('id');
            $table->enum('role', ['superadmin', 'admin', 'lecturer', 'staff'])
                  ->default('lecturer')->after('username');
            $table->string('department_faculty', 255)->nullable()->after('role');
            $table->string('profile_picture', 255)->default('default_avatar.png')->after('department_faculty');
            $table->enum('status', ['active', 'pending', 'inactive'])->default('active')->after('profile_picture');
        });
    }

    public function down(): void
    {
        Schema::table('slge_executives', function (Blueprint $table) {
            $table->dropColumn(['user_code', 'role', 'department_faculty', 'profile_picture', 'status']);
        });
    }
};
