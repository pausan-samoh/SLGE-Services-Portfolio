<?php

namespace App\Http\Controllers;

use App\Models\EMeeting;
use App\Models\EMeetingParticipant;
use App\Models\Executive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EMeetingController extends Controller
{
    private function exec(): Executive { return Auth::guard('executive')->user(); }

    public function index()
    {
        $exec = $this->exec();

        $meetings = $exec->isAdmin()
            ? EMeeting::with(['creator', 'participants.executive'])
                ->orderBy('meeting_date', 'desc')->paginate(15)
            : EMeeting::with(['creator', 'participants'])
                ->whereHas('participants', fn($q) => $q->where('exec_id', $exec->id))
                ->orderBy('meeting_date', 'desc')->paginate(15);

        $allExecs = Executive::whereIn('role', ['superadmin', 'admin', 'lecturer', 'staff'])
            ->where('id', '!=', $exec->id)->orderBy('name')->get();

        $pendingCount = EMeetingParticipant::where('exec_id', $exec->id)
            ->where('status', 'pending')->count();

        return view('aeris.emeetings.index', compact('meetings', 'allExecs', 'pendingCount'));
    }

    public function store(Request $request)
    {
        $exec = $this->exec();
        abort_unless($exec->isAdmin(), 403);

        $request->validate([
            'title'        => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'start_time'   => 'required|date_format:H:i',
            'end_time'     => 'nullable|date_format:H:i',
            'location'     => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'agenda'       => 'nullable|string',
            'participants' => 'nullable|array',
            'participants.*' => 'exists:slge_executives,id',
        ]);

        $meeting = EMeeting::create([
            ...$request->only('title', 'description', 'meeting_date', 'start_time', 'end_time', 'location', 'agenda'),
            'created_by_exec_id' => $exec->id,
        ]);

        foreach ((array) $request->participants as $pid) {
            EMeetingParticipant::create(['meeting_id' => $meeting->id, 'exec_id' => $pid]);
        }

        return back()->with('success', "Meeting '{$meeting->title}' created.");
    }

    public function respond(Request $request, EMeeting $meeting)
    {
        $exec = $this->exec();
        $request->validate([
            'status' => 'required|in:joined,declined',
            'reason' => 'nullable|string|max:500',
        ]);

        EMeetingParticipant::where('meeting_id', $meeting->id)
            ->where('exec_id', $exec->id)
            ->update([
                'status'       => $request->status,
                'reason'       => $request->reason,
                'responded_at' => now(),
            ]);

        return back()->with('success', 'Response recorded.');
    }

    public function updateMinutes(Request $request, EMeeting $meeting)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $request->validate(['minutes' => 'nullable|string']);
        $meeting->update(['minutes' => $request->minutes]);
        return back()->with('success', 'Minutes saved.');
    }

    public function destroy(EMeeting $meeting)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $meeting->delete();
        return back()->with('success', 'Meeting deleted.');
    }
}
