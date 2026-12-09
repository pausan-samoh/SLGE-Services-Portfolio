<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Checkin;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class CertificateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function insertCertificate(Request $request)
    {
        $user = Auth::user();

        $activity = Activity::find($request->input('activity_title'));
        $imagePath = $this->certificateImagePath($activity?->path_image);

        $certificate = Certificate::create([
            'student_id' => $user->studentcode,
            'activity_id' => $request->input('activity_title'),
            'activity_description' => $request->input('activity_name'),
        ]);

        $checkins = Checkin::where('activity_id', $certificate->activity_id)
            ->where('student_id', $certificate->student_id)
            ->get();

        return view('certificateview', compact('certificate', 'checkins', 'imagePath'));
    }

    public function downloadCertificate($id)
    {
        $certificate = Certificate::with(['activity', 'student'])->findOrFail($id);

        $imagePath = $this->certificateImagePath($certificate->activity->path_image);
        $imageSource = $this->certificatePdfImageSource($imagePath);

        $checkins = Checkin::where('activity_id', $certificate->activity_id)
            ->where('student_id', $certificate->student_id)
            ->get();

        // ใช้ view เฉพาะ PDF (ไม่มี layout/menu)
        $html = view('certificate_pdf', compact('certificate', 'checkins', 'imageSource'))->render();

        $pdf = Pdf::loadHTML($html)->setPaper('A4', 'landscape');

        // return $html; // ส่ง HTML กลับไปยังเบราว์เซอร์
        return $pdf->download('certificate.pdf'); // ถ้าต้องการดาวน์โหลด 
    }


    private function certificateImagePath(?string $storedPath): ?string
    {
        if ($storedPath === null || $storedPath === '') {
            return null;
        }

        $relativePath = ltrim(str_replace('\\', '/', $storedPath), '/');
        $relativePath = preg_replace('~^(?:public/)?img/~i', '', $relativePath);

        if (str_contains($relativePath, ':') || in_array('..', explode('/', $relativePath), true)) {
            return null;
        }

        $certificatePath = 'img/certificates/' . $relativePath;
        if (is_file(public_path($certificatePath))) {
            return $certificatePath;
        }

        $imagePath = 'img/' . $relativePath;

        return is_file(public_path($imagePath)) ? $imagePath : null;
    }

    private function certificatePdfImageSource(?string $imagePath): ?string
    {
        if ($imagePath === null) {
            return null;
        }

        $imageDirectory = realpath(public_path('img'));
        $imageFile = realpath(public_path($imagePath));

        if ($imageDirectory === false || $imageFile === false
            || !str_starts_with($imageFile, $imageDirectory . DIRECTORY_SEPARATOR)
            || !is_file($imageFile)) {
            return null;
        }

        $contents = @file_get_contents($imageFile);
        if ($contents === false) {
            return null;
        }

        // Embed the image so Dompdf does not need to open a local file URL on Windows.
        $type = (new \finfo(FILEINFO_MIME_TYPE))->buffer($contents);

        return $type && str_starts_with($type, 'image/') ? 'data:' . $type . ';base64,' . base64_encode($contents) : null;
    }

    // Admin function

    public function showCertificateAdmin()
    {
        $certificate = Certificate::with('activity', 'checkins')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.certificateAdmin', compact('certificate'));
    }

    public function searchCertificate(Request $request)
    {
        $search = $request->input('search');
        $certificate = Certificate::with('activity', 'checkins')
            ->when($search, function ($query, $search) {
                return $query->where('student_id', 'like', "%{$search}%")
                    ->orWhere('activity_id', 'like', "%{$search}%")
                    ->orWhere('activity_description', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Admin.certificateAdmin', compact('certificate'));
    }

    public function resetCertificates()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('certificate')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        return back()->with('success', 'All certificates have been reset successfully.');
    }

    public function downloadCertificates()
    {
        $certificates = Certificate::with('activity', 'student')->get();

        $csvFileName = 'certificates_report_' . date('Ymd') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
        ];

        return response()->stream(function () use ($certificates) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Certificate ID', 'Student Name', 'Activity Name', 'Activity Description']);

            foreach ($certificates as $certificate) {
                fputcsv($handle, [
                    $certificate->id,
                    optional($certificate->student)->prefix_en . ' ' . optional($certificate->student)->firstname_en . ' ' . optional($certificate->student)->lastname_en,
                    optional($certificate->activity)->name,
                    $certificate->activity_description,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
