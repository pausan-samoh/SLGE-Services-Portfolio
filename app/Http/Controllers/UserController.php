<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Checkin;
use App\Models\Executive;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $checkins = collect();
        $bookings = collect();
        $teacher_bookings = collect();

        if ($user instanceof Student) {
            $user->programname_en = str_replace(
                [
                    'Bachelor of Science Program in ',
                    'Bachelor of Arts Program in ',
                    'Bachelor of Engineering Program in ',
                    'Bachelor of Architecture Program in ',
                    'Bachelor of Information Science Program in ',
                    'Bachelor of Public Health Program in ',
                    'Bachelor of Business Administration Program in ',
                    'Bachelor of Communication Arts Program in ',
                    'Bachelor of Fine Arts Program in ',
                    'Bachelor of Political Science Program in ',
                ],
                '',
                $user->programname_en ?? ''
            );

            $checkins = Checkin::where('student_id', $user->studentcode)
                ->with('activity')
                ->orderBy('checked_in_at', 'desc')
                ->get();

            $bookings = Book::where('student_id', $user->studentcode)
                ->with('room')
                ->orderBy('created_at', 'desc')
                ->get();
        } elseif ($user instanceof Executive) {
            $teacher_bookings = Book::whereHas('room', function ($query) use ($user) {
                $query->where('teacher_name', $user->prefix . ' ' . $user->name . ' ' . $user->lastname);
            })
                ->orderBy('status', 'asc')
                ->get();
        }

        return view('index', compact('checkins', 'bookings', 'teacher_bookings'));
    }

    function certificate()
    {
        $user = Auth::user();
        $certificate = Checkin::where('student_id', $user->studentcode)
            ->with('activity')
            // ->where('status', true)
            ->orderBy('checked_in_at', 'desc')
            ->get();
        return view('certificate', compact('certificate'));
    }

    function form()
    {
        return view('form');
    }

    function checkin()
    {
        return view('checkin');
    }

    function otCheckin()
    {
        return view('ot-checkin');
    }

    public function showBooking()
    {
        return view('booking');
    }
}
