<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Executive;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    private function currentUser(): Executive|Student|null
    {
        return Auth::guard('executive')->user() ?? Auth::guard('web')->user();
    }

    private function isExec(): bool
    {
        return Auth::guard('executive')->check();
    }

    // ── Student: browse available slots ──────────────────────────────────
    public function index()
    {
        $user = $this->currentUser();
        $isExec = $this->isExec();

        if (!$isExec) {
            // Student view: available slots grouped by department
            $slots = Appointment::with('lecturer')
                ->available()
                ->orderBy('appointment_day')
                ->orderBy('start_time')
                ->get()
                ->groupBy(fn($a) => $a->lecturer->department_faculty ?? 'Other');

            $myBookings = Appointment::with('lecturer')
                ->where('student_abroad_id', $user->StudentID)
                ->whereIn('status', ['booked', 'approved'])
                ->orderBy('appointment_day')
                ->get();

            return view('aeris.appointments.index', compact('slots', 'myBookings', 'isExec'));
        }

        // Lecturer/Admin view: manage own slots
        $exec = Auth::guard('executive')->user();
        $isAdmin = $exec->isAdmin();

        $mySlots = $isAdmin
            ? Appointment::with('lecturer', 'student')
                ->whereNotIn('status', ['cancelled'])
                ->orderBy('appointment_day')->orderBy('start_time')->get()
            : Appointment::with('student')
                ->forLecturer($exec->id)
                ->whereNotIn('status', ['cancelled'])
                ->orderBy('appointment_day')->orderBy('start_time')->get();

        $lecturers = $isAdmin
            ? Executive::whereIn('role', ['lecturer', 'admin', 'superadmin'])->get()
            : collect();

        return view('aeris.appointments.index', compact('mySlots', 'lecturers', 'isExec', 'isAdmin'));
    }

    // ── Lecturer: create a new available slot ─────────────────────────────
    public function store(Request $request)
    {
        $exec = Auth::guard('executive')->user();

        $request->validate([
            'appointment_day' => 'required|date|after_or_equal:today',
            'start_time'      => 'required|date_format:H:i',
            'end_time'        => 'required|date_format:H:i|after:start_time',
            'meeting_detail'  => 'nullable|string|max:500',
            'lecturer_exec_id' => 'sometimes|exists:slge_executives,id',
        ]);

        Appointment::create([
            'lecturer_exec_id' => $request->input('lecturer_exec_id', $exec->id),
            'appointment_day'  => $request->appointment_day,
            'start_time'       => $request->start_time,
            'end_time'         => $request->end_time,
            'meeting_detail'   => $request->meeting_detail,
            'status'           => 'available',
        ]);

        return back()->with('success', 'Appointment slot created.');
    }

    // ── Student: book a slot ──────────────────────────────────────────────
    public function book(Request $request, Appointment $appointment)
    {
        $student = Auth::guard('web')->user();

        if ($appointment->status !== 'available') {
            return back()->with('error', 'This slot is no longer available.');
        }

        $request->validate(['meeting_detail' => 'nullable|string|max:500']);

        $appointment->update([
            'student_abroad_id' => $student->StudentID,
            'status'            => 'booked',
            'meeting_detail'    => $request->meeting_detail ?? $appointment->meeting_detail,
        ]);

        return back()->with('success', 'Appointment booked. Awaiting lecturer confirmation.');
    }

    // ── Lecturer/Admin: approve ───────────────────────────────────────────
    public function approve(Appointment $appointment)
    {
        $appointment->update(['status' => 'approved']);
        return back()->with('success', 'Appointment approved.');
    }

    // ── Lecturer/Admin/Student: cancel ────────────────────────────────────
    public function cancel(Appointment $appointment)
    {
        $appointment->update([
            'status'           => $appointment->status === 'available' ? 'cancelled' : 'available',
            'student_abroad_id' => null,
        ]);
        return back()->with('success', 'Appointment slot updated.');
    }

    // ── Lecturer/Admin: delete ────────────────────────────────────────────
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Slot deleted.');
    }
}
