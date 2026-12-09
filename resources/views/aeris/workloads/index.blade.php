@extends('layouts.components')
@section('title', 'Activity Workloads')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <h1 class="text-2xl font-extrabold text-slate-800 mb-6">Activity Workloads</h1>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">{{ session($k) }}</div>
    @endif
    @endforeach

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Form --}}
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-5">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-plus-circle text-[#006664]"></i> Add Workload
            </h2>
            <form method="POST" action="{{ route('aeris.workloads.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Title *</label>
                    <input type="text" name="title" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Hours *</label>
                        <input type="number" name="hours" required min="0" step="0.5" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Semester</label>
                        <select name="semester" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                            <option value="">—</option>
                            <option>1</option><option>2</option><option>3</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Academic Year</label>
                    <input type="number" name="academic_year" value="{{ date('Y') + 543 }}" min="2550" max="2600"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Category</label>
                    <input type="text" name="category" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none resize-none"></textarea>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">Submit</button>
            </form>
        </div>

        {{-- Table --}}
        <div class="lg:col-span-3 bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            @if($exec->isAdmin())<th class="px-4 py-3 text-left">Staff</th>@endif
                            <th class="px-4 py-3 text-left">Title</th>
                            <th class="px-4 py-3 text-center">Hours</th>
                            <th class="px-4 py-3 text-left">Category</th>
                            <th class="px-4 py-3 text-center">Semester</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($workloads as $wl)
                        @php $wc = ['pending'=>'amber','approved'=>'emerald','rejected'=>'red'][$wl->status]??'slate'; @endphp
                        <tr class="hover:bg-teal-50/30 align-top">
                            @if($exec->isAdmin())<td class="px-4 py-3 text-xs text-slate-500">{{ $wl->executive->full_name ?? '—' }}</td>@endif
                            <td class="px-4 py-3 font-semibold text-slate-700">
                                {{ $wl->title }}
                                @if($wl->description)<p class="text-xs text-slate-400 font-normal mt-0.5 line-clamp-1">{{ $wl->description }}</p>@endif
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-slate-700">{{ $wl->hours }}</td>
                            <td class="px-4 py-3 text-slate-500 text-xs">{{ $wl->category ?: '—' }}</td>
                            <td class="px-4 py-3 text-center text-xs text-slate-500">
                                {{ $wl->semester ? $wl->semester.'/'.$wl->academic_year : '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($exec->isAdmin())
                                <form method="POST" action="{{ route('aeris.workloads.status', $wl) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                            class="text-xs border border-{{ $wc }}-200 rounded-lg px-2 py-1 bg-{{ $wc }}-50 text-{{ $wc }}-700 font-bold outline-none">
                                        @foreach(['pending','approved','rejected'] as $s)
                                        <option value="{{ $s }}" {{ $wl->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                                @else
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-{{ $wc }}-50 text-{{ $wc }}-700 border border-{{ $wc }}-200">{{ ucfirst($wl->status) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form method="POST" action="{{ route('aeris.workloads.destroy', $wl) }}">@csrf @method('DELETE')
                                    <button class="text-xs font-bold text-red-500 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No workloads yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3">{{ $workloads->links() }}</div>
        </div>
    </div>
</div>
@endsection
