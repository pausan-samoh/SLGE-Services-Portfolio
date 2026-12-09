<?php

namespace App\Http\Controllers;

use App\Models\AerisEvent;
use App\Models\AerisEventCheckin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AerisEventController extends Controller
{
    private function exec() { return Auth::guard('executive')->user(); }
    private function isExec(): bool { return Auth::guard('executive')->check(); }

    public function index()
    {
        $events = AerisEvent::with(['organizer', 'checkins'])
            ->orderBy('event_date', 'desc')->paginate(15);
        $isExec = $this->isExec();
        return view('aeris.events.index', compact('events', 'isExec'));
    }

    public function store(Request $request)
    {
        $exec = $this->exec();
        abort_unless($exec && $exec->isAdmin(), 403);

        $request->validate([
            'title'      => 'required|string|max:255',
            'event_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time'   => 'nullable|date_format:H:i',
            'location'   => 'nullable|string|max:255',
            'description'=> 'nullable|string',
        ]);

        $event = AerisEvent::create([
            ...$request->only('title', 'description', 'event_date', 'start_time', 'end_time', 'location'),
            'organizer_exec_id' => $exec->id,
            'qr_code'           => Str::random(12),
        ]);

        return back()->with('success', "Event '{$event->title}' created.");
    }

    public function checkin(Request $request, AerisEvent $event)
    {
        $isExec = $this->isExec();
        $execId = $isExec ? $this->exec()->id : null;
        $studentId = !$isExec ? Auth::guard('web')->user()->StudentID : null;

        $exists = AerisEventCheckin::where('event_id', $event->id)
            ->when($studentId, fn($q) => $q->where('student_abroad_id', $studentId))
            ->when($execId,    fn($q) => $q->where('exec_id', $execId))
            ->exists();

        if ($exists) return back()->with('error', 'Already checked in.');

        AerisEventCheckin::create([
            'event_id'          => $event->id,
            'student_abroad_id' => $studentId,
            'exec_id'           => $execId,
        ]);

        return back()->with('success', "Checked in to '{$event->title}'.");
    }

    public function destroy(AerisEvent $event)
    {
        abort_unless($this->exec() && $this->exec()->isAdmin(), 403);
        $event->delete();
        return back()->with('success', 'Event deleted.');
    }

    public function participants(AerisEvent $event)
    {
        abort_unless($this->exec() && $this->exec()->isAdmin(), 403);
        $checkins = AerisEventCheckin::with('student', 'executive')
            ->where('event_id', $event->id)->get();
        return view('aeris.events.participants', compact('event', 'checkins'));
    }
}
