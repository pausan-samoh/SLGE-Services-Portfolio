<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\OTActivity;
use App\Models\OTCheckin;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class OTCheckinController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showActivities()
    {
        $activities = OTActivity::orderBy('created_at', 'desc')->get();
        return view('ot-checkin', compact('activities'));
    }

    public function checkin($activityId)
    {
        $user = Auth::user();
        $existing = OTCheckin::where('student_id', $user->studentcode)
            ->where('activity_id', $activityId)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already checked in to this activity.');
        }

        OTCheckin::create([
            'student_id' => $user->studentcode,
            'activity_id' => $activityId,
            'checked_in_at' => now(),
            'checked_out_at' => null,
        ]);

        return back()->with('success', 'You have successfully checked in to the activity.');
    }

    public function checkout($activityId)
    {
        $user = Auth::user();
        $checkin = OTCheckin::where('student_id', $user->studentcode)
            ->where('activity_id', $activityId)
            ->whereNull('checked_out_at')
            ->first();

        if (!$checkin) {
            return back()->with('error', 'You have not checked in to this activity.');
        }

        $minCheckoutTime = \Carbon\Carbon::parse($checkin->checked_in_at)->addHours(2);
        if (now()->lt($minCheckoutTime)) {
            return back()->with('error', 'You can only check out at least 2 hours after checking in.');
        }

        $checkin->checked_out_at = now();
        $checkin->save();
        return back()->with('success', 'You have successfully checked out of the activity.');
    }

    // admin functions

    public function showadminCheckins()
    {
        $checkins = OTCheckin::with('otactivity', 'student')
            ->get()
            ->sort(function ($first, $second) {
                $nameComparison = strcmp(
                    $first->otactivity->name ?? '',
                    $second->otactivity->name ?? ''
                );

                if ($nameComparison !== 0) {
                    return $nameComparison;
                }

                return $second->checked_in_at <=> $first->checked_in_at;
            })
            ->values();

        return view('Admin.ot_checkinAdmin', compact('checkins'));
    }

    public function showadminActivities()
    {
        $activities = OTActivity::all();
        return view('Admin.ot_activityAdmin', compact('activities'));
    }

    public function resetTable()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('otcheckin')->truncate();
        DB::table('otactivities')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        DB::statement('ALTER TABLE otactivities AUTO_INCREMENT = 1;');
        return back()->with('success', 'The table has been reset successfully.');
    }

    public function addActivity(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'gratitude_points' => 'nullable|numeric|min:0',
            'discipline_points' => 'nullable|numeric|min:0',
            'volunteer_points' => 'nullable|numeric|min:0',
            'leadership_points' => 'nullable|numeric|min:0',
            'patriotism_points' => 'nullable|numeric|min:0',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date',
        ]);

        if ($request->start_time && $request->end_time && strtotime($request->end_time) < strtotime($request->start_time)) {
            return back()->with('error', 'end_time must be greater than start_time');
        }

        if ($request->start_time && $request->end_time) {
            $requestStart = \Carbon\Carbon::parse($request->start_time);
            $requestEnd = \Carbon\Carbon::parse($request->end_time);

            // หาจำนวนวันที่ห่างกัน (เทียบจากวันที่เริ่มต้น 00:00)
            $startDay = $requestStart->copy()->startOfDay();
            $endDay = $requestEnd->copy()->startOfDay();
            $diffInDays = $startDay->diffInDays($endDay);

            if ($diffInDays > 0) {
                // วนลูปสร้างกิจกรรมตั้งแต่วันแรกจนถึงวันสุดท้าย
                for ($i = 0; $i <= $diffInDays; $i++) {
                    $currentDay = $startDay->copy()->addDays($i);

                    OTActivity::create([
                        'name' => $request->name . ' (' . "Day" . ' ' . ($i + 1) . ')',
                        'description' => $request->description ?? 'ไม่มีรายละเอียด',
                        'gratitude_points' => $request->gratitude_points ?? 0,
                        'discipline_points' => $request->discipline_points ?? 0,
                        'volunteer_points' => $request->volunteer_points ?? 0,
                        'leadership_points' => $request->leadership_points ?? 0,
                        'patriotism_points' => $request->patriotism_points ?? 0,
                        // ใช้เวลา (Time) เดิมจากที่ส่งมาในทุกๆ วันที่วนลูป
                        'start_time' => $currentDay->copy()->setTimeFromTimeString($requestStart->toTimeString()),
                        'end_time' => $currentDay->copy()->setTimeFromTimeString($requestEnd->toTimeString()),
                    ]);
                }
            } else {
                // กรณีเป็นวันเดียวกัน
                OTActivity::create([
                    'name' => $request->name,
                    'description' => $request->description ?? 'ไม่มีรายละเอียด',
                    'gratitude_points' => $request->gratitude_points ?? 0,
                    'discipline_points' => $request->discipline_points ?? 0,
                    'volunteer_points' => $request->volunteer_points ?? 0,
                    'leadership_points' => $request->leadership_points ?? 0,
                    'patriotism_points' => $request->patriotism_points ?? 0,
                    'start_time' => $requestStart,
                    'end_time' => $requestEnd,
                ]);
            }
        } else {
            // กรณีไม่ได้ส่งเวลามาครบ หรือส่งมาตัวเดียว
            OTActivity::create([
                'name' => $request->name,
                'description' => $request->description ?? 'ไม่มีรายละเอียด',
                'gratitude_points' => $request->gratitude_points ?? 0,
                'discipline_points' => $request->discipline_points ?? 0,
                'volunteer_points' => $request->volunteer_points ?? 0,
                'leadership_points' => $request->leadership_points ?? 0,
                'patriotism_points' => $request->patriotism_points ?? 0,
                'start_time' => $request->start_time ? \Carbon\Carbon::parse($request->start_time) : null,
                'end_time' => $request->end_time ? \Carbon\Carbon::parse($request->end_time) : null,
            ]);
        }

        return back()->with('success', 'The activity has been added successfully.');
    }

    public function searchCheckin(Request $request, $activityId = null)
    {
        $search = $request->input('search');
        $query = OTCheckin::with('otactivity', 'student')
            ->where('student_id', 'like', '%' . $search . '%');

        if ($activityId !== null) {
            $query->where('activity_id', $activityId);
        }

        $checkins = $query->orderBy('checked_in_at', 'desc')->get();

        return view('Admin.ot_checkinAdmin', compact('checkins'));
    }

    public function exportCheckins()
    {
        $checkins = OTCheckin::with('otactivity', 'student')
            ->where('status', 'pending')
            ->get();

        $csvFileName = 'checkins_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
        ];

        return response()->stream(
            function () use ($checkins) {
                $handle = fopen('php://output', 'w');
                // Write UTF-8 BOM for Excel compatibility with Thai language
                fwrite($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($handle, ['ID', 'Student ID', 'Activity Name', 'Checked In At', 'Checked Out At', 'Hours', 'Minutes']);

                foreach ($checkins as $checkin) {
                    $checkedInAt = $checkin->checked_in_at ? \Carbon\Carbon::parse($checkin->checked_in_at) : null;
                    $checkedOutAt = $checkin->checked_out_at ? \Carbon\Carbon::parse($checkin->checked_out_at) : null;
                    $hours = ($checkedInAt && $checkedOutAt) ? (int)$checkedInAt->diffInHours($checkedOutAt) : 'N/A';
                    $minutes = ($checkedInAt && $checkedOutAt) ? $checkedInAt->diffInMinutes($checkedOutAt) % 60 : 'N/A';

                    fputcsv($handle, [
                        $checkin->id,
                        $checkin->student_id,
                        $checkin->otactivity->name,
                        $checkin->checked_in_at,
                        $checkin->checked_out_at ? $checkin->checked_out_at : 'Not Checked Out',
                        $hours,
                        $minutes,
                    ]);
                }

                fclose($handle);
            },
            200,
            $headers
        );
    }

    public function exportAllCheckins()
    {
        $checkins = OTCheckin::with('otactivity', 'student')->get();

        $csvFileName = 'all_checkins_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
        ];

        return response()->stream(
            function () use ($checkins) {
                $handle = fopen('php://output', 'w');
                // Write UTF-8 BOM for Excel compatibility with Thai language
                fwrite($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($handle, ['ID', 'Student ID', 'Activity Name', 'Checked In At', 'Checked Out At', 'Hours', 'Minutes']);

                foreach ($checkins as $checkin) {
                    $checkedInAt = $checkin->checked_in_at ? \Carbon\Carbon::parse($checkin->checked_in_at) : null;
                    $checkedOutAt = $checkin->checked_out_at ? \Carbon\Carbon::parse($checkin->checked_out_at) : null;
                    $hours = ($checkedInAt && $checkedOutAt) ? (int)$checkedInAt->diffInHours($checkedOutAt) : 'N/A';
                    $minutes = ($checkedInAt && $checkedOutAt) ? $checkedInAt->diffInMinutes($checkedOutAt) % 60 : 'N/A';

                    fputcsv($handle, [
                        $checkin->id,
                        $checkin->student_id,
                        $checkin->otactivity->name,
                        $checkin->checked_in_at,
                        $checkin->checked_out_at ? $checkin->checked_out_at : 'Not Checked Out',
                        $hours,
                        $minutes,
                    ]);
                }

                fclose($handle);
            },
            200,
            $headers
        );
    }

    public function filterByStatus(Request $request)
    {
        $status = $request->input('status');
        $checkins = OTCheckin::with('otactivity', 'student')
            ->where('status', $status)
            ->orderBy('checked_in_at', 'desc')
            ->get();

        return view('Admin.ot_checkinAdmin', compact('checkins'));
    }

    public function resetCheckins()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('otcheckin')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        return back()->with('success', 'All check-ins have been reset successfully.');
    }

    public function updateStatus(Request $request, $activityId)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $checkin = OTCheckin::findOrFail($activityId);

        if (!Schema::hasColumn('checkins', 'status')) {
            return back()->with('error', 'The status column does not exist in the checkins table.');
        }

        $checkin->status = $request->status;
        $checkin->save();

        return back()->with('success', 'The check-in status has been updated successfully.');
    }

    public function toggleActivityStatus($activityId)
    {
        $activity = OTActivity::findOrFail($activityId);
        $activity->is_active = !$activity->is_active;
        $activity->save();

        return back()->with('success', 'The activity status has been toggled successfully.');
    }

    public function deleteActivity($activityId)
    {
        OTCheckin::where('activity_id', $activityId)->delete();
        $activity = OTActivity::findOrFail($activityId);
        $activity->delete();

        return back()->with('success', 'The activity has been deleted successfully.');
    }

    public function approveAllPending()
    {
        $checkins = OTCheckin::where('status', 'pending')->get();

        foreach ($checkins as $checkin) {
            $checkin->status = 'approved';
            $checkin->save();
        }

        return back()->with('success', 'All pending check-ins have been approved successfully.');
    }

    public function editActivity($activityId)
    {
        $activity = OTActivity::findOrFail($activityId);
        return view('Admin.editot_activity', compact('activity'));
    }

    public function updateActivity(Request $request, $activityId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'gratitude_points' => 'nullable|integer|min:0',
            'discipline_points' => 'nullable|integer|min:0',
            'volunteer_points' => 'nullable|integer|min:0',
            'leadership_points' => 'nullable|integer|min:0',
            'patriotism_points' => 'nullable|integer|min:0',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date',
        ]);

        if ($request->start_time && $request->end_time && strtotime($request->end_time) < strtotime($request->start_time)) {
            return back()->with('error', 'end_time must be greater than start_time');
        }

        $activity = OTActivity::findOrFail($activityId);
        $activity->update($request->all());

        return redirect()->route('admin.otactivity.index')->with('success', 'The activity has been updated successfully.');
    }

    public function deleteCheckin($checkinId)
    {
        $checkin = OTCheckin::findOrFail($checkinId);
        $checkin->delete();

        return back()->with('success', 'The check-in has been deleted successfully.');
    }

    public function showOTUser()
    {
        $otusers = Student::where('otuser', true)->get();
        return view('Admin.ot_user-manager', compact('otusers'));
    }

    public function OTsubmit(Request $request)
    {
        $request->validate([
            'studentcode' => 'required|string',
            'key-pass' => 'required|string',
        ]);

        $student = Student::where('studentcode', $request->studentcode)->first();
        $keyPass = $request->input('key-pass');

        if ($keyPass !== 'WUSAC3514') {
            return back()->with('error', 'Invalid key password');
        }

        if (!$student) {
            return back()->with('error', 'No student found with this student code');
        }

        if ($student->otuser === true) {
            return back()->with('error', 'This student is already an admin');
        }

        $student->otuser = true;
        $student->save();

        return back()->with('success', 'Successfully granted admin privileges to ' . $student->firstname_en . ' ' . $student->lastname_en);
    }

    public function removeOTAdmin($studentcode)
    {
        $student = Student::where('studentcode', $studentcode)->first();

        if (!$student) {
            return back()->with('error', 'This student does not exist.');
        }

        $student->otuser = false;
        $student->save();

        return back()->with('success', 'The OT user has been removed successfully.');
    }

    public function searchOTAdmin(Request $request)
    {
        $search = $request->input('search');
        $otusers = Student::where('otuser', true)
            ->where('studentcode', 'like', '%' . $search . '%')
            ->get();

        return view('Admin.ot_user-manager', compact('otusers'));
    }
}
