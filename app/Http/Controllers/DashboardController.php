<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use App\Models\Certificate;
use App\Models\Checkin;
use App\Models\Evaluate;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function dashboard()
    {
        $checkins = Checkin::with('student', 'activity')->get();
        $certificates = Certificate::with('student')->get();
        $evaluates = Evaluate::with('student')->get();
        $activities = Activity::all();
        $faculties = $checkins->groupBy(function ($checkin) {
            return optional($checkin->student)->facultyname_en;
        })->map(function ($group, $facultyname_en) {
            return [
                'facultyname_en' => $facultyname_en,
                'total' => $group->count(),
            ];
        })->values();

        return view('Admin.dashboard', compact('checkins', 'faculties', 'certificates', 'evaluates', 'activities'));
    }

    public function filterDashboard(Request $request)
    {
        $faculty = $request->input('faculty');
        $activityName = $request->input('activity');
        $activities = Activity::all();
        $evaluates = Evaluate::all();

        $checkins = Checkin::with('student', 'activity')
            ->when($faculty, function ($query) use ($faculty) {
                return $query->whereHas('student', function ($q) use ($faculty) {
                    $q->where('facultyname_en', $faculty);
                });
            })
            ->when($activityName, function ($query) use ($activityName) {
                return $query->whereHas('activity', function ($q) use ($activityName) {
                    $q->where('name', $activityName);
                });
            })
            ->get();

        $certificates = Certificate::with('student')->get();
        $faculties = $checkins->groupBy(function ($checkin) {
            return optional($checkin->student)->facultyname_en;
        })->map(function ($group, $facultyname_en) {
            return [
                'facultyname_en' => $facultyname_en,
                'total' => $group->count(),
            ];
        })->values();

        return view('Admin.dashboard', compact('checkins', 'faculties', 'certificates', 'activities', 'evaluates'));
    }

    public function downloadDashboard(Request $request)
    {
        $checkins = Checkin::with('student', 'activity')->get();

        $csvFileName = 'dashboard_report_' . date('Ymd') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
        ];

        return response()->stream(function () use ($checkins) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Checkin ID', 'Student Name', 'Activity Name', 'Faculty Name']);

            foreach ($checkins as $checkin) {
                fputcsv($handle, [
                    $checkin->id,
                    optional($checkin->student)->prefix_en . ' ' . optional($checkin->student)->firstname_en . ' ' . optional($checkin->student)->lastname_en,
                    optional($checkin->activity)->name,
                    optional($checkin->student)->facultyname_en,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
