<?php

namespace App\Http\Controllers;

use App\Models\Supply;
use App\Models\SupplyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplyController extends Controller
{
    private function isExec(): bool { return Auth::guard('executive')->check(); }
    private function exec()  { return Auth::guard('executive')->user(); }

    public function index()
    {
        $supplies = Supply::withCount(['requests as pending_count' => fn($q) => $q->where('status','pending')])->get();
        $isExec = $this->isExec();

        $myRequests = $isExec
            ? SupplyRequest::with('supply')->where('exec_id', $this->exec()->id)->latest()->get()
            : SupplyRequest::with('supply')->where('student_abroad_id', Auth::guard('web')->user()->StudentID)->latest()->get();

        $allRequests = ($isExec && $this->exec()->isAdmin())
            ? SupplyRequest::with('supply','student','executive')->latest()->paginate(20)
            : null;

        return view('aeris.supplies.index', compact('supplies', 'isExec', 'myRequests', 'allRequests'));
    }

    public function storeSupply(Request $request)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $request->validate(['name'=>'required|string|max:255','quantity'=>'required|integer|min:0','unit'=>'nullable|string|max:50','category'=>'nullable|string|max:100']);
        Supply::create($request->only('name','category','quantity','unit','description'));
        return back()->with('success','Supply item added.');
    }

    public function requestItem(Request $request, Supply $supply)
    {
        $request->validate(['quantity_requested'=>'required|integer|min:1','purpose'=>'nullable|string|max:500']);

        if ($supply->quantity < $request->quantity_requested) {
            return back()->with('error', 'Not enough stock available.');
        }

        $isExec = $this->isExec();
        SupplyRequest::create([
            'supply_id'          => $supply->id,
            'exec_id'            => $isExec ? $this->exec()->id : null,
            'student_abroad_id'  => !$isExec ? Auth::guard('web')->user()->StudentID : null,
            'quantity_requested' => $request->quantity_requested,
            'purpose'            => $request->purpose,
        ]);

        return back()->with('success', 'Request submitted.');
    }

    public function updateRequest(Request $request, SupplyRequest $supplyRequest)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $request->validate(['status'=>'required|in:pending,approved,rejected,returned']);

        $old = $supplyRequest->status;
        $new = $request->status;
        $supplyRequest->update(['status' => $new]);

        // adjust stock
        if ($new === 'approved' && $old !== 'approved') {
            $supplyRequest->supply->decrement('quantity', $supplyRequest->quantity_requested);
        } elseif ($new === 'returned' && $old === 'approved') {
            $supplyRequest->supply->increment('quantity', $supplyRequest->quantity_requested);
            $supplyRequest->update(['return_date' => now()]);
        } elseif ($old === 'approved' && in_array($new, ['rejected','pending'])) {
            $supplyRequest->supply->increment('quantity', $supplyRequest->quantity_requested);
        }

        return back()->with('success', 'Request updated.');
    }
}
