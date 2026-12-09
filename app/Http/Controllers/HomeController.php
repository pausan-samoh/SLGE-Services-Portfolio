<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Checkin;
use App\Models\Executive;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    function register()
    {
        $admin = Student::where('is_admin', true)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('Admin.admin_manager', compact('admin'));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'studentcode' => 'required|string',
            'key-pass' => 'required|string',
        ]);

        $student = Student::where('studentcode', $request->studentcode)->first();
        $student = Executive::where('code', $request->studentcode)->first() ?? $student;
        $keyPass = $request->input('key-pass');

        if ($keyPass !== 'WUSAC3514') {
            return back()->with('error', 'Invalid key password');
        }

        if (!$student) {
            return back()->with('error', 'No student found with this student code');
        }

        if ($student->is_admin) {
            return back()->with('error', 'This student is already an admin');
        }

        $student->is_admin = true;
        $student->save();

        return back()->with('success', 'Successfully granted admin privileges to ' . $student->firstname_en . ' ' . $student->lastname_en);
    }

    public function removeAdmin($studentcode)
    {
        $student = Student::where('studentcode', $studentcode)->first();
        $student = Executive::where('code', $studentcode)->first() ?? $student;

        $student->is_admin = false;
        $student->save();

        return back()->with('success', 'Successfully removed admin privileges from ' . $student->firstname_en . ' ' . $student->lastname_en);
    }

    public function searchAdmin(Request $request)
    {
        $search = $request->input('search');
        $admin = Student::where('is_admin', true)
            ->where(function ($query) use ($search) {
                $query->where('studentcode', 'like', '%' . $search . '%')
                    ->orWhere(DB::raw("CONCAT(firstname_en, ' ', lastname_en)"), 'like', '%' . $search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.admin_manager', compact('admin'));
    }

    public function generateHash()
    {
        $executives = Executive::all();

        foreach ($executives as $executive) {
            if (!Hash::needsRehash($executive->password)) {
            continue;
            }
            $executive->password = Hash::make($executive->password);
            $executive->save();
        }

        return back()->with('success', 'All executive passwords have been hashed successfully.');
    }
}
