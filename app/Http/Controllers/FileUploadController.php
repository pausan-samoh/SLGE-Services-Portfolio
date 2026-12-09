<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Form;
use Illuminate\Support\Facades\DB;
use App\Models\Activity;
use App\Models\Checkin;

class FileUploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function showForm($activityId)
    {
        $activityId = request()->route('activityId');
        $activity = Activity::find($activityId);
        return view('form', compact('activity', 'activityId'));
    }

    public function addAnswer(Request $request)
    {
        $user = Auth::user();
        $studentCode = $user->studentcode;
        $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'answer' => 'required|string|max:255',
        ]);

        $activityId = $request->input('activity_id');
        $formData = [
            'username' => $user->prefix_th . ' ' . $user->firstname_th . ' ' . $user->lastname_th,
            'student_code' => $studentCode,
            'activity_id' => $activityId,
            'answer' => $request->input('answer'),
            'mobile' => $user->mobile,
        ];

        if (Form::where('student_code', $studentCode)
            ->where('activity_id', $activityId)
            ->first()
        ) {
            return back()->with('error', 'You have already submitted a form for this activity.');
        }

        $form = Form::create($formData);
        Checkin::where('student_id', $studentCode)
            ->where('activity_id', $activityId)
            ->update(['form_id' => $form->id]);

        return redirect()->route('checkin.index')->with('success', 'Form submitted successfully.');
    }

    // admin controller

    public function FormController()
    {
        $forms = Form::with('student')->orderBy('created_at', 'desc')->get();
        return view('Admin.form-controller', compact('forms'));
    }

    public function deleteForm($id)
    {
        $form = Form::find($id);
        $changeCheckin = Checkin::where('form_id', $id)->first();

        if ($changeCheckin) {
            $changeCheckin->form_id = null;
            $changeCheckin->save();
        }

        if ($form) {
            // ลบข้อมูลจากฐานข้อมูล
            Form::destroy($id);

            return redirect()->back()->with('success', 'File deleted successfully!');
        }
        return redirect()->back()->with('error', 'File not found.');
    }

    public function searchForm(Request $request)
    {
        $search = $request->input('search');
        $forms = Form::where('student_code', 'like', '%' . $search . '%')
            ->orWhere('username', 'like', '%' . $search . '%')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.form-controller', compact('forms'));
    }

    public function resetForms()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('form')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return back()->with('success', 'All forms have been reset successfully.');
    }

    public function showAnswer($id)
    {
        $form = Form::find($id);
        if ($form) {
            return view('Admin.form-answer', compact('form'));
        }
        return redirect()->back()->with('error', 'Form not found.');
    }

    public function exportForms()
    {
        $forms = Form::with('student')->get();
        $csvFileName = 'forms_' . date('Ymd_His') . '.csv';
        $filePath = storage_path('app/' . $csvFileName);

        $fileHandle = fopen($filePath, 'w');

        // Write UTF-8 BOM to fix Thai language display in Excel
        fwrite($fileHandle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($fileHandle, ['ID', 'Username', 'Activity ID', 'Student Code', 'Mobile', 'Answer']);

        foreach ($forms as $form) {
            fputcsv($fileHandle, [
                $form->id,
                $form->username,
                $form->activity_id,
                $form->student_code,
                $form->mobile,
                $form->answer,
            ]);
        }

        fclose($fileHandle);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
