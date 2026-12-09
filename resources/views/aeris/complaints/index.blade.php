@extends('layouts.components')
@section('title', 'Complaints')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">

    <h1 class="text-2xl font-extrabold text-slate-800 mb-6">Complaints</h1>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border
        {{ $k==='success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-red-50 border-red-200 text-red-700' }}">
        {{ session($k) }}
    </div>
    @endif
    @endforeach

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Submit form --}}
        @if(!$isExec || (Auth::guard('executive')->user() && !Auth::guard('executive')->user()->isAdmin()))
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6">
            <h2 class="text-base font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-amber-500"></i> Submit Complaint
            </h2>
            <form method="POST" action="{{ route('aeris.complaints.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Category</label>
                    <select name="category" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                        <option value="">— Select —</option>
                        @foreach(['Facilities','Academic','Service','IT/System','Other'] as $cat)
                        <option>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Title *</label>
                    <input type="text" name="title" required maxlength="255"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Description</label>
                    <textarea name="description" rows="4"
                              class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none resize-none"></textarea>
                </div>
                <button type="submit"
                        class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl hover:opacity-90 transition text-sm">
                    Submit
                </button>
            </form>
        </div>
        @endif

        {{-- List --}}
        <div class="{{ (!$isExec || (Auth::guard('executive')->user() && !Auth::guard('executive')->user()->isAdmin())) ? 'lg:col-span-2' : 'lg:col-span-3' }} bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="text-base font-extrabold text-slate-800">
                    {{ $isExec && Auth::guard('executive')->user()->isAdmin() ? 'All Complaints' : 'My Complaints' }}
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left">Title</th>
                            <th class="px-4 py-3 text-left">Category</th>
                            @if($isExec && Auth::guard('executive')->user()->isAdmin())
                            <th class="px-4 py-3 text-left">Submitted by</th>
                            @endif
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-left">Date</th>
                            @if($isExec && Auth::guard('executive')->user()->isAdmin())
                            <th class="px-4 py-3 text-center">Update</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($complaints as $c)
                        @php
                            $colors = ['pending'=>'amber','in_progress'=>'blue','resolved'=>'emerald','closed'=>'slate'];
                            $col = $colors[$c->status] ?? 'slate';
                        @endphp
                        <tr class="hover:bg-teal-50/30 align-top">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-800">{{ $c->title }}</p>
                                @if($c->description)<p class="text-xs text-slate-400 mt-0.5 line-clamp-2">{{ $c->description }}</p>@endif
                                @if($c->admin_note)<p class="text-xs text-teal-600 mt-1 italic bg-teal-50 px-2 py-1 rounded">Admin: {{ $c->admin_note }}</p>@endif
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $c->category ?: '—' }}</td>
                            @if($isExec && Auth::guard('executive')->user()->isAdmin())
                            <td class="px-4 py-3 text-slate-500 text-xs">
                                @if($c->student) {{ $c->student->firstname_en }} {{ $c->student->lastname_en }}
                                @elseif($c->executive) {{ $c->executive->name }} @else — @endif
                            </td>
                            @endif
                            <td class="px-4 py-3 text-center">
                                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-{{ $col }}-50 text-{{ $col }}-700 border border-{{ $col }}-200">
                                    {{ ucfirst(str_replace('_',' ',$c->status)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $c->created_at->format('j M Y') }}</td>
                            @if($isExec && Auth::guard('executive')->user()->isAdmin())
                            <td class="px-4 py-3">
                                <details>
                                    <summary class="text-xs font-bold text-[#006664] cursor-pointer">Update</summary>
                                    <form method="POST" action="{{ route('aeris.complaints.update', $c) }}" class="mt-2 space-y-2">
                                        @csrf @method('PATCH')
                                        <select name="status" class="w-full border border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:ring-1 focus:ring-[#006664] outline-none">
                                            @foreach(['pending','in_progress','resolved','closed'] as $s)
                                            <option value="{{ $s }}" {{ $c->status===$s?'selected':'' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                                            @endforeach
                                        </select>
                                        <textarea name="admin_note" rows="2" placeholder="Admin note…"
                                                  class="w-full border border-slate-200 rounded-lg px-2 py-1.5 text-xs outline-none resize-none">{{ $c->admin_note }}</textarea>
                                        <button type="submit" class="w-full bg-[#006664] text-white text-xs font-bold py-1.5 rounded-lg">Save</button>
                                    </form>
                                </details>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No complaints found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
