<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use Illuminate\Support\Facades\Storage;
use App\Models\Executive;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function image(Room $room)
    {
        $path = $room->path_image;
        abort_unless($path, 404);

        $disk = Storage::disk('public');
        if (!$disk->fileExists($path)) {
            $disk = Storage::build(['driver' => 'local', 'root' => public_path('storage')]);
        }

        abort_unless($disk->fileExists($path), 404);

        return $disk->response($path, headers: ['X-Content-Type-Options' => 'nosniff']);
    }

    // Admin
    public function showAdminRoom()
    {
        $rooms = Room::orderByRaw('path_image IS NULL DESC')->get();
        $only_rooms = $rooms->unique('name')->values()->all();
        return view('Admin.roomAdmin', compact('rooms', 'only_rooms'));
    }

    public function createRoom(Request $request)
    {
        // assign attributes individually to avoid mass-assignment issues
        $room = new Room();
        $room->teacher_name = $request->input('teacher') ?? $request->input('teacher_name');
        $room->position = $request->input('position');
        $room->date = $request->input('date');
        $room->room_number = $request->input('room_number');
        $room->save();

        return redirect()->route('admin.room')->with('success', 'Room created successfully.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048', // max 2MB
        ]);

        $room = Room::find($request->route('roomId'));

        if ($room) {
            // Delete old image if exists
            if ($room->path_image) {
                Storage::disk('public')->delete($room->path_image);
            }

            // Store new image
            $file = $request->file('image');
            $dir = 'Teacher_image';
            $filename = $file->getClientOriginalName();

            $path = $file->storeAs($dir, $filename, 'public');
            $room->path_image = $path;
            $room->save();

            return redirect()->route('admin.room')->with('success', 'Image uploaded successfully.');
        } else {
            return redirect()->route('admin.room')->with('error', 'Room not found.');
        }
    }

    public function editRoom(Request $request, $id)
    {
        $room = Room::find($id);

        if ($room) {
            return view('Admin.editRoom', compact('room'));
        } else {
            return redirect()->route('admin.room')->with('error', 'Room not found.');
        }
    }

    public function updateRoom(Request $request, $id)
    {
        $room = Room::find($id);
        $executive = Executive::where(Room::raw("CONCAT(prefix, ' ', name, ' ', lastname)"), $room->teacher_name)->first();

        if ($room && $executive) {
            $room->teacher_name = $request->input('prefix') . ' ' . $request->input('name') . ' ' . $request->input('lastname');
            $room->position = $request->input('position');
            $room->date = $request->input('date');
            $room->room_number = $request->input('room_number');
            $room->save();

            $executive->prefix = $request->input('prefix');
            $executive->name = $request->input('name');
            $executive->lastname = $request->input('lastname');
            $executive->save();

            return redirect()->route('booking')->with('success', 'Room updated successfully.');
        } else {
            return redirect()->route('booking')->with('error', 'Room not found.');
        }
    }

    public function deleteRoom(Request $request)
    {
        $room = Room::find($request->input('room_id'));

        if ($room) {
            // Delete associated image if exists
            if ($room->path_image) {
                Storage::disk('public')->delete($room->path_image);
            }
            $room->delete();
            return redirect()->route('admin.room')->with('success', 'Room deleted successfully.');
        } else {
            return redirect()->route('admin.room')->with('error', 'Room not found.');
        }
    }
}
