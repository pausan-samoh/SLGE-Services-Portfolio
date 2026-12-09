<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // User
    public function index()
    {
        $rooms = Room::all();
        $selected_room = Room::where('teacher_name', Auth::user()->prefix . ' ' . Auth::user()->name . ' ' . Auth::user()->lastname)->first() ?? null;
        $check_availability = collect();
        
        return view('booking', compact('rooms', 'selected_room', 'check_availability'));
    }

    public function checkBooking(Request $request)
    {
        $rooms = Room::all();
        $selected_room = Room::find($request->input('room_id'));
        $check_availability = Book::where('room_id', $request->input('room_id'))->get();
        $check_student_booking = Book::where('student_id', Auth::user()->studentcode)
            ->first();

        return view('booking', compact('rooms', 'selected_room', 'check_availability', 'check_student_booking'))->with('success', 'Room availability checked.');
    }

    public function submitBooking(Request $request)
    {
        Auth::user();
        $room = Book::where('room_id', $request->input('room_id'))
            ->where('date', $request->input('BookingDate'))
            ->first();
        if (Student::where('studentcode', Auth::user()->studentcode)->doesntExist()) {
            return redirect()->back()->with('error', 'Student ID not found. Please try again.');
        }

        $fullname = Auth::user()->prefix_en . ' ' . Auth::user()->firstname_en . ' ' . Auth::user()->lastname_en;

        if ($request->input('room_id') == null) {
            return redirect()->back()->with('error', 'No room selected for booking.');
        }
        if ($room) {
            return redirect()->back()->with('error', 'This room is already booked. Please choose another room.');
        }
        $room = Room::find($request->input('room_id'));
        $booking = new Book();
        $booking->room_id = $room->id;
        $booking->date = $request->input('BookingDate');
        $booking->student_id = Auth::user()->studentcode;
        $booking->full_name = $fullname;
        $booking->additional_requests = $request->input('activities');
        $booking->save();

        $LineTeacherId = $room->line_id;

        $this->sendLineMessage('Hi, Mr./Ms. ' . $room->teacher_name . ', Room ' . $room->room_number . ' has been booked on ' . $request->input('BookingDate') . ' by ' . $fullname . '.', $LineTeacherId);

        return redirect()->back()->with('success', 'Room booked successfully.');
    }

    public function sendLineMessage($message, $to = null)
    {
        $token = env('LINE_ACCESS_TOKEN');
        $to = $to ?? env('LINE_USER_ID');

        if (empty($token) || empty($to)) {
            Log::warning('LINE push skipped: missing LINE_ACCESS_TOKEN or recipient (LINE_PUSH_TO/LINE_USER_ID).');
            return;
        }

        Http::timeout(10)
            ->retry(3, 250)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->post('https://api.line.me/v2/bot/message/push', [
                'to' => $to,
                'messages' => [
                    [
                        'type' => 'text',
                        'text' => $message,
                    ],
                ],
            ])->throw();
    }

    // Teacher

    public function approveBooking(Request $request, $id)
    {
        $booking = Book::find($id);
        if ($booking) {
            $booking->status = 1;
            $booking->save();

            return redirect()->back()->with('success', 'Booking approved successfully.');
        }
        return redirect()->back()->with('error', 'Booking not found.');
    }

    public function cancelBooking(Request $request, $id)
    {
        $booking = Book::find($id);
        if ($booking) {
            $booking->status = 2;
            $booking->save();

            return redirect()->back()->with('success', 'Booking cancelled successfully.');
        }
        return redirect()->back()->with('error', 'Booking not found.');
    }

    // Admin
    public function showAdminBook()
    {
        $bookings = Book::with('student')->orderBy('status')->orderByRaw("STR_TO_DATE(date, '%Y-%m-%d') DESC")->get();

        return view('Admin.bookAdmin', compact('bookings'));
    }

    public function deleteBooking($id)
    {
        $booking = Book::find($id);
        if ($booking) {
            $booking->delete();
            return redirect()->back()->with('success', 'Booking deleted successfully.');
        }
        return redirect()->back()->with('error', 'Booking not found.');
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Book::find($id);
        if ($booking) {
            $booking->status = $request->input('status');
            $booking->save();
            return redirect()->back()->with('success', 'Booking status updated successfully.');
        }
        return redirect()->back()->with('error', 'Booking not found.');
    }
}
