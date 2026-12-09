<?php

namespace App\Http\Controllers;

use App\Models\EOffice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EOfficeController extends Controller
{
    private function exec() { return Auth::guard('executive')->user(); }

    public function index(Request $request)
    {
        $exec = $this->exec();
        $search = $request->input('q');
        $category = $request->input('cat');

        $docs = EOffice::with('uploader')
            ->when($search, fn($q) => $q->where('title', 'like', "%$search%"))
            ->when($category, fn($q) => $q->where('category', $category))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $categories = EOffice::distinct()->pluck('category')->filter()->sort()->values();

        return view('aeris.eoffice.index', compact('docs', 'exec', 'search', 'category', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'file'     => 'nullable|file|max:20480|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png',
        ]);

        $filePath = null;
        $fileName = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('eoffice', 'public');
        }

        EOffice::create([
            'title'               => $request->title,
            'description'         => $request->description,
            'category'            => $request->category,
            'file_path'           => $filePath,
            'file_name'           => $fileName,
            'uploaded_by_exec_id' => $this->exec()->id,
        ]);

        return back()->with('success', 'Document uploaded.');
    }

    public function updateStatus(Request $request, EOffice $document)
    {
        abort_unless($this->exec()->isAdmin(), 403);
        $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $document->update(['status' => $request->status]);
        return back()->with('success', 'Status updated.');
    }

    public function destroy(EOffice $document)
    {
        $exec = $this->exec();
        abort_unless($exec->isAdmin() || $document->uploaded_by_exec_id === $exec->id, 403);

        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();
        return back()->with('success', 'Document deleted.');
    }
}
