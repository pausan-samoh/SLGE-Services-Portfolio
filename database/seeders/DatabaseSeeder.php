<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local') || config('database.default') !== 'sqlite') {
            throw new \RuntimeException('The portfolio demo seeder requires local SQLite.');
        }

        DB::table('student_abroad')->updateOrInsert(['studentcode' => 'DEMO001'], [
            'prefix_th' => 'นาย',
            'prefix_en' => 'Mr.',
            'firstname_th' => 'นักศึกษา',
            'lastname_th' => 'ตัวอย่าง',
            'firstname_en' => 'Demo',
            'lastname_en' => 'Student',
            'facultyname_th' => 'สำนักวิชาตัวอย่าง',
            'facultyname_en' => 'Demo Faculty',
            'programname_th' => 'หลักสูตรตัวอย่าง',
            'programname_en' => 'Demo Program',
            'citizenid' => hash('sha256', 'slge-demo-local'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
