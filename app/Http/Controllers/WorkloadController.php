<?php

namespace App\Http\Controllers;

use App\Models\Workload;
use App\Models\Executive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkloadController extends Controller
{
    private function exec(): Executive { return Auth::guard('executive')->user(); }

    public function index()
    {
        $exec = $this->exec();
        $workloads = $exec->isAdmin()
            ? Workload::with('executive')->orderBy('created_at','desc')->paginate(20)
            : Workload::where('exec_id', $exec->id)->orderBy('created_at','desc')->paginate(20);
        return view('aeris.workloads.index', compact('workloads', 'exec'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'hours'         => 'required|numeric|min:0',
            'category'      => 'nullable|string|max:100',
            'academic_year' => 'nullable|integer|min:2500|max:2600',
            'semester'      => 'nullable|integer|min:1|max:3',
            'description'   => 'nullable|string',
        ]);
        Workload::create([...$request->only('title','description','hours','category','academic_year','semester'), 'exec_id' => $this->exec()->id]);
        return back()->with('success','Workload added.');
    }

    public function updateStatus(Request $request, Workload $workload)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $workload->update(['status' => $request->status]);
        return back()->with('success','Status updated.');
    }

    public function destroy(Workload $workload)
    {
        $exec = $this->exec();
        abort_unless($exec->isAdmin() || $workload->exec_id === $exec->id, 403);
        $workload->delete();
        return back()->with('success','Workload deleted.');
    }
}
