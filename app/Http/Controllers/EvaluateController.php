<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Activity;
use App\Models\Checkin;
use App\Models\Evaluate;

class EvaluateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showEvaluate()
    {
        $activityId = request()->route('activityId');
        return view('Evaluate', compact('activityId'));
    }

    public function addEvaluate(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'rating1' => 'required|integer|min:1|max:5',
            'rating2' => 'required|integer|min:1|max:5',
            'rating3' => 'required|integer|min:1|max:5',
            'rating4' => 'required|integer|min:1|max:5',
            'rating5' => 'required|integer|min:1|max:5',
            'rating6' => 'required|integer|min:1|max:5',
            'rating7' => 'required|integer|min:1|max:5',
            'rating8' => 'required|integer|min:1|max:5',
            'comment1' => 'nullable|string|max:1000',
            'comment2' => 'nullable|string|max:1000',
            'comment3' => 'nullable|string|max:1000',
        ]);
        $user = Auth::user();
        $studentCode = $user->studentcode;
        $evaluateData = [
            'studentcode' => $studentCode,
            'activity_id' => $request->input('activity_id'),
            'rating1' => $request->input('rating1'),
            'rating2' => $request->input('rating2'),
            'rating3' => $request->input('rating3'),
            'rating4' => $request->input('rating4'),
            'rating5' => $request->input('rating5'),
            'rating6' => $request->input('rating6'),
            'rating7' => $request->input('rating7'),
            'rating8' => $request->input('rating8'),
            'comment1' => $request->input('comment1'),
            'comment2' => $request->input('comment2'),
            'comment3' => $request->input('comment3'),
            'status' => 'pending',
        ];

        if (Evaluate::where('studentcode', $studentCode)
            ->where('activity_id', $request->input('activity_id'))
            ->first()
        ) {
            return back()->with('error', 'You have already submitted an evaluation for this activity.');
        }

        $evaluate = Evaluate::create($evaluateData);
        Checkin::where('student_id', $studentCode)
            ->where('activity_id', $request->input('activity_id'))
            ->update(['evaluation_id' => $evaluate->id]);

        return redirect()->route('checkin.index')->with('success', 'Evaluation submitted successfully.');
    }

    // admin function

    public function viewEvaluations()
    {
        $evaluates = Evaluate::with('activity')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.evaluateAdmin', compact('evaluates'));
    }

    public function showEvaluations($activityId)
    {
        $comment = Evaluate::with('student')
            ->where('id', $activityId)
            ->first();

        $activity = Activity::findOrFail($comment->activity_id);
        return view('Admin.commentAdmin', compact('comment', 'activity'));
    }

    public function deleteEvaluation($evaluationId)
    {
        $evaluate = Evaluate::findOrFail($evaluationId);
        $changeCheckin = Checkin::where('evaluation_id', $evaluate->id)->first();
        if ($changeCheckin) {
            $changeCheckin->evaluation_id = null;
            $changeCheckin->save();
        }
        $evaluate->delete();

        return redirect()->route('admin.evaluate')->with('success', 'Evaluation deleted successfully.');
    }

    public function updateStatus(Request $request, $evaluationId)
    {
        $request->validate([
            'status' => 'required',
        ]);

        $evaluate = Evaluate::findOrFail($evaluationId);
        $evaluate->status = $request->input('status');
        $evaluate->save();

        return redirect()->route('admin.evaluate')->with('success', 'Evaluation status updated successfully.');
    }

    public function searchEvaluations(Request $request)
    {
        $search = $request->input('search');
        $evaluates = Evaluate::with('activity')
            ->when($search, function ($query, $search) {
                return $query->where('studentcode', 'like', "%{$search}%")
                    ->orWhere('activity_id', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            })
            ->get();

        return view('Admin.evaluateAdmin', compact('evaluates'));
    }

    public function exportEvaluations()
    {
        $evaluates = Evaluate::with('activity')->get();

        $filename = 'evaluations_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $columns = [
            'ID', 'Created At', 'Student Code', 'Activity', 'Rating1', 'Rating2', 'Rating3', 'Rating4',
            'Rating5', 'Rating6', 'Rating7', 'Rating8', 'Comment1', 'Comment2', 'Comment3', 'Status'
        ];

        $callback = function () use ($evaluates, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($evaluates as $evaluate) {
                fputcsv($file, [
                    $evaluate->id,
                    $evaluate->created_at,
                    $evaluate->studentcode,
                    $evaluate->activity->name,
                    $evaluate->rating1,
                    $evaluate->rating2,
                    $evaluate->rating3,
                    $evaluate->rating4,
                    $evaluate->rating5,
                    $evaluate->rating6,
                    $evaluate->rating7,
                    $evaluate->rating8,
                    $evaluate->comment1,
                    $evaluate->comment2,
                    $evaluate->comment3,
                    $evaluate->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function filterByStatus(Request $request)
    {
        $status = $request->input('status');
        $evaluates = Evaluate::with('activity')
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->get();

        return view('Admin.evaluateAdmin', compact('evaluates'));
    }

    public function resetEvaluations()
    {
        Evaluate::truncate();
        return redirect()->route('Admin.evaluateAdmin')->with('success', 'All evaluations have been reset.');
    }
}
