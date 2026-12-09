<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Activity;
use App\Models\Checkin;
use App\Models\Form;
use App\Models\Evaluate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;



class CheckinController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showActivities()
    {
        $activities = Activity::orderBy('created_at', 'desc')
            ->with('evaluate')
            ->get();
        return view('checkin', compact('activities'));
    }

    public function checkin($activityId)
    {
        $user = Auth::user();

        $existing = Checkin::where('student_id', $user->studentcode)
            ->where('activity_id', $activityId)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already checked in to this activity.');
        }

        Checkin::create([
            'student_id' => $user->studentcode,
            'activity_id' => $activityId,
            'checked_in_at' => now(),
        ]);

        return back()->with('success', 'You have successfully checked in to the activity.');
    }

    // admin functions

    public function showadminCheckins()
    {
        $checkins = Checkin::with('activity', 'student')
            ->orderBy('checked_in_at', 'desc')
            ->get();

        return view('Admin.checkinAdmin', compact('checkins'));
    }

    public function showadminActivities()
    {
        $activities = Activity::all();
        return view('Admin.activitiesAdmin', compact('activities'));
    }

    public function resetTable()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('checkins')->truncate();
        DB::table('activities')->truncate();
        DB::table('form')->truncate();
        DB::table('evaluate')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        DB::statement('ALTER TABLE activities AUTO_INCREMENT = 1;');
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

        Activity::create([
            'name' => $request->name,
            'description' => $request->description ?? 'no description',
            'gratitude_points' => $request->gratitude_points ?? 0,
            'discipline_points' => $request->discipline_points ?? 0,
            'volunteer_points' => $request->volunteer_points ?? 0,
            'leadership_points' => $request->leadership_points ?? 0,
            'patriotism_points' => $request->patriotism_points ?? 0,
            'start_time' => $request->start_time ? \Carbon\Carbon::parse($request->start_time) : null,
            'end_time' => $request->end_time ? \Carbon\Carbon::parse($request->end_time) : null,
        ]);

        return back()->with('success', 'The activity has been added successfully.');
    }

    public function downloadActivities()
    {
        $activities = Activity::all();

        $csvFileName = 'activities_report_' . date('Ymd') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
        ];

        return response()->stream(function () use ($activities) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Activity ID', 'Name', 'Description', 'Start Time', 'End Time']);

            foreach ($activities as $activity) {
                fputcsv($handle, [
                    $activity->id,
                    $activity->name,
                    $activity->description,
                    $activity->start_time,
                    $activity->end_time,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function searchCheckin(Request $request, $activityId = null)
    {
        $search = $request->input('search');
        $query = Checkin::with('activity', 'student')
            ->where('student_id', 'like', '%' . $search . '%');

        if ($activityId !== null) {
            $query->where('activity_id', $activityId);
        }

        $checkins = $query->orderBy('checked_in_at', 'desc')->get();

        return view('Admin.checkinAdmin', compact('checkins'));
    }

    public function exportCheckins()
    {
        $checkins = Checkin::with('activity', 'student')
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
                fputcsv($handle, ['ID', 'Student ID', 'Activity Name', 'Checked In At']);

                foreach ($checkins as $checkin) {
                    fputcsv($handle, [
                        $checkin->id,
                        $checkin->student_id,
                        $checkin->activity->name ?? 'N/A',
                        $checkin->checked_in_at,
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
        $checkins = Checkin::with('activity', 'student')->get();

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
                fputcsv($handle, ['ID', 'Student ID', 'Activity Name', 'Checked In At']);

                foreach ($checkins as $checkin) {
                    fputcsv($handle, [
                        $checkin->id,
                        $checkin->student_id,
                        $checkin->activity->name ?? 'N/A',
                        $checkin->checked_in_at,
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
        $checkins = Checkin::with('activity', 'student')
            ->where('status', $status)
            ->orderBy('checked_in_at', 'desc')
            ->get();

        return view('Admin.checkinAdmin', compact('checkins'));
    }

    public function resetCheckins()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('checkins')->truncate();
        DB::table('form')->truncate();
        DB::table('evaluate')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        return back()->with('success', 'All check-ins have been reset successfully.');
    }

    public function updateStatus(Request $request, $activityId)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $checkin = Checkin::findOrFail($activityId);

        if (!Schema::hasColumn('checkins', 'status')) {
            return back()->with('error', 'The status column does not exist in the checkins table.');
        }

        $checkin->status = $request->status;
        $checkin->save();

        return back()->with('success', 'The check-in status has been updated successfully.');
    }

    public function toggleActivityStatus($activityId)
    {
        $activity = Activity::findOrFail($activityId);
        $activity->is_active = !$activity->is_active;
        $activity->save();

        return back()->with('success', 'The activity status has been toggled successfully.');
    }

    public function deleteActivity($activityId)
    {
        Checkin::where('activity_id', $activityId)->delete();
        $activity = Activity::findOrFail($activityId);
        Form::where('activity_id', $activityId)->delete();
        Evaluate::where('activity_id', $activityId)->delete();
        $activity->delete();

        return back()->with('success', 'The activity has been deleted successfully.');
    }

    public function approveAllPending()
    {
        $checkins = Checkin::where('status', 'pending')->get();

        foreach ($checkins as $checkin) {
            $checkin->status = 'approved';
            $checkin->save();
        }

        return back()->with('success', 'All pending check-ins have been approved successfully.');
    }

    public function editActivity($activityId)
    {
        $activity = Activity::findOrFail($activityId);
        return view('Admin.editActivity', compact('activity'));
    }


    public function updateActivity(Request $request, $activityId)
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

        $activity = Activity::findOrFail($activityId);
        $activity->update($request->all());

        return redirect()->route('admin.checkin.index')->with('success', 'The activity has been updated successfully.');
    }

    public function deleteCheckin($checkinId)
    {
        $checkin = Checkin::findOrFail($checkinId);
        $checkin->delete();
        Form::where('activity_id', $checkin->activity_id)->delete();
        Evaluate::where('activity_id', $checkin->activity_id)->delete();

        return back()->with('success', 'The check-in has been deleted successfully.');
    }

    public function search(Request $request)
    {
        $search = $request->input('search');
        $checkins = Checkin::with('activity', 'student')
            ->whereHas('student', function ($query) use ($search) {
                $query->where('studentcode', 'like', '%' . $search . '%')
                    ->orWhere(DB::raw("CONCAT(firstname_en, ' ', lastname_en)"), 'like', '%' . $search . '%');
            })
            ->orderBy('checked_in_at', 'desc')
            ->get();

        return view('Admin.checkinAdmin', compact('checkins'));
    }
}
