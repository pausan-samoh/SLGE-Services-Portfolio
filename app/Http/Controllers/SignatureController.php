<?php

namespace App\Http\Controllers;

use App\Models\Signature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SignatureController extends Controller
{
    private function exec() { return Auth::guard('executive')->user(); }

    public function index()
    {
        $exec = $this->exec();
        $signature = Signature::where('exec_id', $exec->id)->first();
        return view('aeris.signatures.index', compact('exec', 'signature'));
    }

    public function image()
    {
        $signature = Signature::where('exec_id', $this->exec()->id)->firstOrFail();
        $disk = Storage::disk('public');
        abort_unless($signature->signature_file && $disk->fileExists($signature->signature_file), 404);

        return $disk->response($signature->signature_file, headers: [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'signature_file' => 'required|image|max:5120',
            'pin'            => 'required|digits:4|confirmed',
        ]);

        $exec = $this->exec();
        $path = $request->file('signature_file')->store('signatures', 'public');

        Signature::updateOrCreate(
            ['exec_id' => $exec->id],
            [
                'signature_file' => $path,
                'pin_hash'       => Hash::make($request->pin),
            ]
        );

        return back()->with('success', 'Signature and PIN saved.');
    }

    public function verifyPin(Request $request)
    {
        $request->validate(['pin' => 'required|digits:4']);
        $exec = $this->exec();
        $sig = Signature::where('exec_id', $exec->id)->first();

        if (!$sig || !Hash::check($request->pin, $sig->pin_hash)) {
            return response()->json(['verified' => false, 'message' => 'Invalid PIN.'], 403);
        }
        return response()->json(['verified' => true, 'signature_url' => route('aeris.signatures.image')]);
    }
}
