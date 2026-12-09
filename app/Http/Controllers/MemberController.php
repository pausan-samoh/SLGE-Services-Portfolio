<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showForm()
    {

        return view('form_member');
    }

    public function submit(Request $request)
    {
        if (Member::where('studentcode', Auth::user()->studentcode)->exists()) {
            return redirect()->back()->with('error', 'คุณได้ส่งข้อมูลไปแล้ว ไม่สามารถส่งซ้ำได้');
        }

        Member::create([
            'studentcode' => Auth::user()->studentcode,
            'position' => $request->input('position'),
            'answer1' => $request->input('answer1'),
            'answer2' => $request->input('answer2'),
            'answer3' => $request->input('answer3'),
            'answer4' => $request->input('answer4'),
            'answer5' => $request->input('answer5'),
            'answer6' => $request->input('answer6'),
            'answer7' => $request->input('answer7'),
            'answer8' => $request->input('answer8'),
            'answer9' => $request->input('answer9'),
            'answer10' => $request->input('answer10'),
            'answer11' => $request->input('answer11'),
        ]);

        return redirect()->route('member.form')->with('success', 'ข้อมูลของคุณถูกส่งเรียบร้อยแล้ว');
    }

    // admin function to show all members

    public function showMembers()
    {
        $members = Member::with('student')
            ->orderByDesc('created_at')
            ->get();

        return view('Admin.member', compact('members'));
    }

    public function answer(Request $request)
    {
        $member = Member::where('id', $request->id)
            ->with('student')
            ->first();

        return view('Admin.answer', compact('member'));
    }

    public function deleteMember($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('admin.member')->with('success', 'Member deleted successfully');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $member = Member::findOrFail($id);
        $member->status = $request->status;
        $member->save();

        return redirect()->route('admin.member')->with('success', 'Member status updated successfully');
    }

    public function searchMembers(Request $request)
    {
        $search = $request->input('search');
        $members = Member::with('student')
            ->where('studentcode', 'like', '%' . $search . '%')
            ->orderByDesc('created_at')
            ->get();

        return view('Admin.member', compact('members'));
    }

    public function resetMembers()
    {
        Member::truncate();

        return redirect()->route('admin.member')->with('success', 'All members have been reset successfully');
    }
}
