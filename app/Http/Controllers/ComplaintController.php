<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    private function isExec(): bool { return Auth::guard('executive')->check(); }

    public function index()
    {
        $isExec = $this->isExec();

        if ($isExec) {
            $exec = Auth::guard('executive')->user();
            $complaints = $exec->isAdmin()
                ? Complaint::with('student', 'executive')
                    ->orderByRaw("FIELD(status,'pending','in_progress','resolved','closed')")
                    ->orderBy('created_at', 'desc')->get()
                : Complaint::where('exec_id', $exec->id)
                    ->orderBy('created_at', 'desc')->get();
        } else {
            $student = Auth::guard('web')->user();
            $complaints = Complaint::where('student_abroad_id', $student->StudentID)
                ->orderBy('created_at', 'desc')->get();
        }

        return view('aeris.complaints.index', compact('complaints', 'isExec'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category'    => 'nullable|string|max:100',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $data = $request->only('category', 'title', 'description');

        if ($this->isExec()) {
            $data['exec_id'] = Auth::guard('executive')->id();
        } else {
            $data['student_abroad_id'] = Auth::guard('web')->user()->StudentID;
        }

        Complaint::create($data);
        return back()->with('success', 'Complaint submitted successfully.');
    }

    public function update(Request $request, Complaint $complaint)
    {
        $exec = Auth::guard('executive')->user();
        abort_unless($exec && $exec->isAdmin(), 403);

        $request->validate([
            'status'     => 'required|in:pending,in_progress,resolved,closed',
            'admin_note' => 'nullable|string',
        ]);

        $complaint->update($request->only('status', 'admin_note'));
        return back()->with('success', 'Complaint updated.');
    }
}
