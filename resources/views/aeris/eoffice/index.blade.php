@extends('layouts.components')
@section('title', 'E-Office')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">

    <h1 class="text-2xl font-extrabold text-slate-800 mb-6">E-Office Documents</h1>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">
        {{ session($k) }}
    </div>
    @endif
    @endforeach

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Upload form --}}
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-file-upload text-[#006664]"></i> Upload Document
            </h2>
            <form method="POST" action="{{ route('aeris.eoffice.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Title *</label>
                    <input type="text" name="title" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Category</label>
                    <input type="text" name="category" list="cat-list" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    <datalist id="cat-list">
                        @foreach($categories as $c)<option value="{{ $c }}">@endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">File (max 20MB)</label>
                    <input type="file" name="file" class="w-full text-sm text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#006664] hover:file:bg-teal-100">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">
                    Upload
                </button>
            </form>
        </div>

        {{-- Document list --}}
        <div class="lg:col-span-3">
            {{-- Filter bar --}}
            <form method="GET" action="{{ route('aeris.eoffice.index') }}" class="flex flex-wrap gap-2 mb-4">
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search title…"
                           class="w-full pl-8 pr-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-[#006664] outline-none bg-white/80">
                </div>
                <select name="cat" class="border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none bg-white/80">
                    <option value="">All categories</option>
                    @foreach($categories as $c)<option value="{{ $c }}" {{ $category===$c?'selected':'' }}>{{ $c }}</option>@endforeach
                </select>
                <button type="submit" class="px-4 py-2.5 bg-[#006664] text-white text-sm font-bold rounded-xl hover:opacity-90">Filter</button>
            </form>

            <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left">Title</th>
                                <th class="px-4 py-3 text-left">Category</th>
                                <th class="px-4 py-3 text-left">Uploaded by</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-left">Date</th>
                                <th class="px-4 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($docs as $doc)
                            @php $sc = ['pending'=>'amber','approved'=>'emerald','rejected'=>'red'][$doc->status]??'slate'; @endphp
                            <tr class="hover:bg-teal-50/30 align-top">
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-800">{{ $doc->title }}</p>
                                    @if($doc->description)<p class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $doc->description }}</p>@endif
                                </td>
                                <td class="px-4 py-3 text-slate-500">{{ $doc->category ?: '—' }}</td>
                                <td class="px-4 py-3 text-slate-500 text-xs">{{ $doc->uploader->full_name ?? '—' }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if($exec->isAdmin())
                                    <form method="POST" action="{{ route('aeris.eoffice.status', $doc) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="text-xs border border-{{ $sc }}-200 rounded-lg px-2 py-1 bg-{{ $sc }}-50 text-{{ $sc }}-700 font-bold outline-none focus:ring-1 focus:ring-[#006664]">
                                            @foreach(['pending','approved','rejected'] as $s)
                                            <option value="{{ $s }}" {{ $doc->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                    @else
                                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-{{ $sc }}-50 text-{{ $sc }}-700 border border-{{ $sc }}-200">
                                        {{ ucfirst($doc->status) }}
                                    </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-400 whitespace-nowrap">{{ $doc->created_at->format('j M Y') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($doc->file_path)
                                        <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                                           class="text-xs font-bold text-[#006664] hover:underline">
                                            <i class="fas fa-download mr-1"></i>File
                                        </a>
                                        @endif
                                        @if($exec->isAdmin() || $doc->uploaded_by_exec_id === $exec->id)
                                        <form method="POST" action="{{ route('aeris.eoffice.destroy', $doc) }}">@csrf @method('DELETE')
                                            <button class="text-xs font-bold text-red-500 hover:underline">Delete</button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">No documents found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3">{{ $docs->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
