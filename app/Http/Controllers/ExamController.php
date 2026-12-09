<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    private function isExec(): bool { return Auth::guard('executive')->check(); }
    private function exec()  { return Auth::guard('executive')->user(); }

    // ── List exams ────────────────────────────────────────────────────────
    public function index()
    {
        $isExec = $this->isExec();
        $exams = $isExec && $this->exec()->isAdmin()
            ? Exam::with('creator')->withCount('questions','submissions')->latest()->paginate(15)
            : Exam::where('is_active', true)->withCount('questions')->latest()->paginate(15);
        return view('aeris.exams.index', compact('exams', 'isExec'));
    }

    // ── Create exam (admin) ───────────────────────────────────────────────
    public function store(Request $request)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $request->validate([
            'title'              => 'required|string|max:255',
            'time_limit_minutes' => 'required|integer|min:1',
            'start_at'           => 'nullable|date',
            'end_at'             => 'nullable|date|after_or_equal:start_at',
        ]);
        Exam::create([
            ...$request->only('title','description','time_limit_minutes','start_at','end_at'),
            'created_by_exec_id' => $this->exec()->id,
        ]);
        return back()->with('success','Exam created.');
    }

    // ── Manage questions ──────────────────────────────────────────────────
    public function questions(Exam $exam)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $questions = $exam->questions()->get();
        return view('aeris.exams.questions', compact('exam', 'questions'));
    }

    public function storeQuestion(Request $request, Exam $exam)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $request->validate([
            'question'       => 'required|string',
            'correct_answer' => 'required|in:a,b,c,d',
            'points'         => 'required|integer|min:1',
        ]);
        ExamQuestion::create(['exam_id' => $exam->id, ...$request->only('question','choice_a','choice_b','choice_c','choice_d','correct_answer','points')]);
        return back()->with('success','Question added.');
    }

    public function destroyQuestion(ExamQuestion $question)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $question->delete();
        return back()->with('success','Question deleted.');
    }

    // ── Toggle active ─────────────────────────────────────────────────────
    public function toggle(Exam $exam)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $exam->update(['is_active' => !$exam->is_active]);
        return back()->with('success', $exam->is_active ? 'Exam activated.' : 'Exam deactivated.');
    }

    // ── Take exam (student/exec) ──────────────────────────────────────────
    public function take(Exam $exam)
    {
        abort_unless($exam->isAvailable(), 403, 'This exam is not available.');

        $isExec = $this->isExec();
        $sid = !$isExec ? Auth::guard('web')->user()->StudentID : null;
        $eid = $isExec ? $this->exec()->id : null;

        $alreadyDone = ExamSubmission::where('exam_id', $exam->id)
            ->when($sid, fn($q) => $q->where('student_abroad_id', $sid))
            ->when($eid, fn($q) => $q->where('exec_id', $eid))
            ->exists();

        if ($alreadyDone) return redirect()->route('aeris.exams.index')->with('error','You have already submitted this exam.');

        $questions = $exam->questions()->get()->shuffle();
        return view('aeris.exams.take', compact('exam', 'questions'));
    }

    // ── Submit answers ────────────────────────────────────────────────────
    public function submit(Request $request, Exam $exam)
    {
        $isExec = $this->isExec();
        $sid = !$isExec ? Auth::guard('web')->user()->StudentID : null;
        $eid = $isExec ? $this->exec()->id : null;

        $questions = $exam->questions()->get();
        $score = 0;
        $total = $questions->sum('points');

        foreach ($questions as $q) {
            $ans = $request->input('answer_' . $q->id);
            if ($ans && $ans === $q->correct_answer) {
                $score += $q->points;
            }
        }

        ExamSubmission::create([
            'exam_id'           => $exam->id,
            'student_abroad_id' => $sid,
            'exec_id'           => $eid,
            'score'             => $score,
            'total_points'      => $total,
        ]);

        return redirect()->route('aeris.exams.index')
            ->with('success', "Exam submitted! Your score: {$score}/{$total}");
    }

    // ── Results (admin) ───────────────────────────────────────────────────
    public function results(Exam $exam)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $submissions = ExamSubmission::with('student','executive')
            ->where('exam_id', $exam->id)
            ->orderBy('score','desc')->paginate(30);
        return view('aeris.exams.results', compact('exam','submissions'));
    }
}
