<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReceiptController extends Controller
{
    private function exec() { return Auth::guard('executive')->user(); }

    public function index(Request $request)
    {
        $exec = $this->exec();
        $receipts = Receipt::with('issuer', 'student')
            ->when(!$exec->isAdmin(), fn($q) => $q->where('issued_by_exec_id', $exec->id))
            ->orderBy('receipt_date', 'desc')
            ->paginate(20);

        $summary = Receipt::when(!$exec->isAdmin(), fn($q) => $q->where('issued_by_exec_id', $exec->id))
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')->get();

        return view('aeris.receipts.index', compact('receipts', 'summary', 'exec'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_name' => 'nullable|string|max:255',
            'amount'         => 'required|numeric|min:0',
            'purpose'        => 'nullable|string|max:255',
            'category'       => 'required|in:income,expense,other',
            'receipt_date'   => 'required|date',
            'file'           => 'nullable|file|max:10240|mimes:pdf,jpg,jpeg,png',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('receipts', 'public');
        }

        $exec = $this->exec();
        $number = 'REC-' . strtoupper($exec->code ?? substr($exec->username,0,4)) . '-' . date('Ymd') . '-' . rand(100,999);

        Receipt::create([
            ...$request->only('recipient_name', 'amount', 'purpose', 'category', 'receipt_date'),
            'receipt_number'     => $number,
            'issued_by_exec_id'  => $exec->id,
            'file_path'          => $filePath,
        ]);

        return back()->with('success', "Receipt {$number} created.");
    }

    public function destroy(Receipt $receipt)
    {
        $exec = $this->exec();
        abort_unless($exec->isAdmin() || $receipt->issued_by_exec_id === $exec->id, 403);
        if ($receipt->file_path) Storage::disk('public')->delete($receipt->file_path);
        $receipt->delete();
        return back()->with('success', 'Receipt deleted.');
    }
}
