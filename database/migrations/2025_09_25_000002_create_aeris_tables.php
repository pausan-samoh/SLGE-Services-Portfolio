<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates all 13 AERIS module tables in the slgeservices database.
 * Foreign keys reference slge_executives(id) for staff/lecturer and
 * student_abroad(StudentID) for students — using nullable unsigned bigints
 * so either side can be NULL when not applicable.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Appointments ──────────────────────────────────────────────
        Schema::create('aeris_appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lecturer_exec_id');          // slge_executives.id
            $table->unsignedBigInteger('student_abroad_id')->nullable(); // student_abroad.StudentID
            $table->date('appointment_day');
            $table->time('start_time');
            $table->time('end_time');
            $table->text('meeting_detail')->nullable();
            $table->enum('status', ['available', 'booked', 'approved', 'cancelled'])->default('available');
            $table->timestamps();

            $table->foreign('lecturer_exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });

        // ── 2. Complaints ────────────────────────────────────────────────
        Schema::create('aeris_complaints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_abroad_id')->nullable();
            $table->unsignedBigInteger('exec_id')->nullable();       // staff can also complain
            $table->string('category', 100)->nullable();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'resolved', 'closed'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        // ── 3. Aeris Events (separate from WUSAC activities) ─────────────
        Schema::create('aeris_events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location', 255)->nullable();
            $table->unsignedBigInteger('organizer_exec_id');
            $table->string('qr_code', 255)->nullable();
            $table->timestamps();

            $table->foreign('organizer_exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });

        // ── 4. Aeris Event Check-ins ──────────────────────────────────────
        Schema::create('aeris_event_checkins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('student_abroad_id')->nullable();
            $table->unsignedBigInteger('exec_id')->nullable();
            $table->timestamp('checkin_time')->useCurrent();

            $table->foreign('event_id')->references('id')->on('aeris_events')->onDelete('cascade');
            $table->unique(['event_id', 'student_abroad_id']);
        });

        // ── 5. Library Books ──────────────────────────────────────────────
        Schema::create('aeris_books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('author', 255)->nullable();
            $table->string('isbn', 50)->nullable();
            $table->string('category', 100)->nullable();
            $table->unsignedInteger('total_copies')->default(1);
            $table->unsignedInteger('available_copies')->default(1);
            $table->string('cover_image', 255)->nullable();
            $table->string('barcode', 100)->nullable()->unique();
            $table->timestamps();
        });

        // ── 6. Library Borrowings ─────────────────────────────────────────
        Schema::create('aeris_borrowings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_abroad_id')->nullable();
            $table->unsignedBigInteger('exec_id')->nullable();
            $table->unsignedBigInteger('book_id');
            $table->timestamp('borrow_date')->useCurrent();
            $table->date('due_date');
            $table->timestamp('return_date')->nullable();
            $table->enum('status', ['active', 'returned', 'overdue'])->default('active');
            $table->timestamps();

            $table->foreign('book_id')->references('id')->on('aeris_books')->onDelete('cascade');
        });

        // ── 7. E-Meetings ────────────────────────────────────────────────
        Schema::create('aeris_emeetings', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->date('meeting_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('location', 255)->nullable();
            $table->text('agenda')->nullable();
            $table->text('minutes')->nullable();
            $table->unsignedBigInteger('created_by_exec_id');
            $table->timestamps();

            $table->foreign('created_by_exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });

        // ── 8. E-Meeting Participants ────────────────────────────────────
        Schema::create('aeris_emeeting_participants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('meeting_id');
            $table->unsignedBigInteger('exec_id');
            $table->enum('status', ['pending', 'joined', 'declined'])->default('pending');
            $table->text('reason')->nullable();
            $table->timestamp('responded_at')->nullable();

            $table->foreign('meeting_id')->references('id')->on('aeris_emeetings')->onDelete('cascade');
            $table->foreign('exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
            $table->unique(['meeting_id', 'exec_id']);
        });

        // ── 9. E-Office Documents ─────────────────────────────────────────
        Schema::create('aeris_eoffice', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('file_name', 255)->nullable();
            $table->unsignedBigInteger('uploaded_by_exec_id');
            $table->string('category', 100)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            $table->foreign('uploaded_by_exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });

        // ── 10. Supplies ─────────────────────────────────────────────────
        Schema::create('aeris_supplies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('category', 100)->nullable();
            $table->unsignedInteger('quantity')->default(0);
            $table->string('unit', 50)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('aeris_supply_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('supply_id');
            $table->unsignedBigInteger('student_abroad_id')->nullable();
            $table->unsignedBigInteger('exec_id')->nullable();
            $table->unsignedInteger('quantity_requested')->default(1);
            $table->enum('status', ['pending', 'approved', 'rejected', 'returned'])->default('pending');
            $table->text('purpose')->nullable();
            $table->timestamp('request_date')->useCurrent();
            $table->timestamp('return_date')->nullable();
            $table->timestamps();

            $table->foreign('supply_id')->references('id')->on('aeris_supplies')->onDelete('cascade');
        });

        // ── 11. Receipts / Financial Docs ─────────────────────────────────
        Schema::create('aeris_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number', 50)->unique();
            $table->unsignedBigInteger('issued_by_exec_id');
            $table->unsignedBigInteger('student_abroad_id')->nullable();
            $table->string('recipient_name', 255)->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('purpose', 255)->nullable();
            $table->enum('category', ['income', 'expense', 'other'])->default('income');
            $table->string('file_path', 255)->nullable();
            $table->date('receipt_date');
            $table->timestamps();

            $table->foreign('issued_by_exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });

        // ── 12. Workloads ────────────────────────────────────────────────
        Schema::create('aeris_workloads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exec_id');
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('academic_year')->nullable();
            $table->unsignedTinyInteger('semester')->nullable();
            $table->decimal('hours', 5, 1)->default(0);
            $table->string('category', 100)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();

            $table->foreign('exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });

        // ── 13. Examinations ──────────────────────────────────────────────
        Schema::create('aeris_exams', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by_exec_id');
            $table->unsignedSmallInteger('time_limit_minutes')->default(60);
            $table->boolean('is_active')->default(false);
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->timestamps();

            $table->foreign('created_by_exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });

        Schema::create('aeris_exam_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->text('question');
            $table->string('choice_a', 255)->nullable();
            $table->string('choice_b', 255)->nullable();
            $table->string('choice_c', 255)->nullable();
            $table->string('choice_d', 255)->nullable();
            $table->enum('correct_answer', ['a', 'b', 'c', 'd'])->nullable();
            $table->unsignedSmallInteger('points')->default(1);
            $table->timestamps();

            $table->foreign('exam_id')->references('id')->on('aeris_exams')->onDelete('cascade');
        });

        Schema::create('aeris_exam_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('student_abroad_id')->nullable();
            $table->unsignedBigInteger('exec_id')->nullable();
            $table->unsignedSmallInteger('score')->default(0);
            $table->unsignedSmallInteger('total_points')->default(0);
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();

            $table->foreign('exam_id')->references('id')->on('aeris_exams')->onDelete('cascade');
        });

        // ── 14. Short URLs ────────────────────────────────────────────────
        Schema::create('aeris_short_urls', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('target_url', 2048);
            $table->unsignedBigInteger('created_by_exec_id');
            $table->unsignedInteger('click_count')->default(0);
            $table->timestamps();

            $table->foreign('created_by_exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });

        // ── 15. Signatures & PIN ──────────────────────────────────────────
        Schema::create('aeris_signatures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exec_id')->unique();
            $table->string('signature_file', 255)->nullable();
            $table->string('pin_hash', 255)->nullable();   // bcrypt PIN
            $table->timestamps();

            $table->foreign('exec_id')->references('id')->on('slge_executives')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        $tables = [
            'aeris_signatures', 'aeris_short_urls',
            'aeris_exam_submissions', 'aeris_exam_questions', 'aeris_exams',
            'aeris_workloads', 'aeris_receipts',
            'aeris_supply_requests', 'aeris_supplies',
            'aeris_eoffice', 'aeris_emeeting_participants', 'aeris_emeetings',
            'aeris_borrowings', 'aeris_books',
            'aeris_event_checkins', 'aeris_events',
            'aeris_complaints', 'aeris_appointments',
        ];
        foreach ($tables as $t) {
            Schema::dropIfExists($t);
        }
    }
};
