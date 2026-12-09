@extends('layouts.components')
@section('title', 'E-Meeting')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">

    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">E-Meeting</h1>
            @if($pendingCount > 0)
            <p class="text-sm text-amber-600 font-semibold mt-0.5">
                <i class="fas fa-bell mr-1"></i>{{ $pendingCount }} pending invitation(s) awaiting your response
            </p>
            @endif
        </div>
    </div>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">
        {{ session($k) }}
    </div>
    @endif
    @endforeach

    @php $exec = Auth::guard('executive')->user(); @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Create form (admin only) --}}
        @if($exec->isAdmin())
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-plus-circle text-[#006664]"></i> Schedule Meeting
            </h2>
            <form method="POST" action="{{ route('aeris.emeetings.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Title *</label>
                    <input type="text" name="title" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Date *</label>
                        <input type="date" name="meeting_date" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Start *</label>
                        <input type="time" name="start_time" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">End</label>
                        <input type="time" name="end_time" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Location</label>
                        <input type="text" name="location" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Agenda</label>
                    <textarea name="agenda" rows="3" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Invite Participants</label>
                    <div class="max-h-40 overflow-y-auto border border-slate-200 rounded-xl divide-y divide-slate-100">
                        @foreach($allExecs as $e)
                        <label class="flex items-center gap-2.5 px-3 py-2 hover:bg-teal-50/50 cursor-pointer">
                            <input type="checkbox" name="participants[]" value="{{ $e->id }}" class="accent-[#006664]">
                            <span class="text-sm text-slate-700">{{ $e->full_name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">
                    Create Meeting
                </button>
            </form>
        </div>
        @endif

        {{-- Meeting list --}}
        <div class="{{ $exec->isAdmin() ? 'lg:col-span-2' : 'lg:col-span-3' }} space-y-4">
            @forelse($meetings as $m)
            @php
                $myParticipant = $m->participants->firstWhere('exec_id', $exec->id);
                $statusColors = ['pending'=>'amber','joined'=>'emerald','declined'=>'red'];
            @endphp
            <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3 border-b border-slate-100">
                    <div class="flex-1 min-w-0">
                        <h3 class="font-extrabold text-slate-800">{{ $m->title }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5">
                            <span><i class="far fa-calendar-alt mr-1"></i>{{ $m->meeting_date->format('l, j M Y') }}</span>
                            <span><i class="far fa-clock mr-1"></i>{{ substr($m->start_time,0,5) }}{{ $m->end_time ? ' – '.substr($m->end_time,0,5) : '' }}</span>
                            @if($m->location)<span><i class="fas fa-map-marker-alt mr-1"></i>{{ $m->location }}</span>@endif
                        </p>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0 flex-wrap">
                        @if($myParticipant)
                        @php $mc = $statusColors[$myParticipant->status] ?? 'slate'; @endphp
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-{{ $mc }}-50 text-{{ $mc }}-700 border border-{{ $mc }}-200">
                            {{ ucfirst($myParticipant->status) }}
                        </span>
                        @endif
                        @if($exec->isAdmin())
                        <form method="POST" action="{{ route('aeris.emeetings.destroy', $m) }}">@csrf @method('DELETE')
                            <button class="text-xs font-bold px-3 py-1 border border-red-300 text-red-500 rounded-lg hover:bg-red-50">Delete</button>
                        </form>
                        @endif
                    </div>
                </div>

                <div class="px-5 py-4 space-y-3">
                    {{-- Agenda --}}
                    @if($m->agenda)
                    <div class="bg-slate-50 rounded-xl p-3">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Agenda</p>
                        <p class="text-sm text-slate-700 whitespace-pre-line">{{ $m->agenda }}</p>
                    </div>
                    @endif

                    {{-- Participants list --}}
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs text-slate-400 font-semibold self-center">Participants:</span>
                        @foreach($m->participants as $p)
                        @php $pc = $statusColors[$p->status] ?? 'slate'; @endphp
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-{{ $pc }}-50 text-{{ $pc }}-700 border border-{{ $pc }}-200">
                            {{ $p->executive->full_name ?? '—' }}
                        </span>
                        @endforeach
                    </div>

                    {{-- Respond (if invited and pending) --}}
                    @if($myParticipant && $myParticipant->status === 'pending')
                    <form method="POST" action="{{ route('aeris.emeetings.respond', $m) }}" class="flex flex-wrap gap-2 items-end">
                        @csrf
                        <input type="text" name="reason" placeholder="Reason (optional)"
                               class="flex-1 min-w-[180px] border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                        <button type="submit" name="status" value="joined"
                                class="px-4 py-2 text-xs font-bold bg-emerald-600 text-white rounded-xl hover:opacity-90 transition">
                            Accept
                        </button>
                        <button type="submit" name="status" value="declined"
                                class="px-4 py-2 text-xs font-bold bg-red-500 text-white rounded-xl hover:opacity-90 transition">
                            Decline
                        </button>
                    </form>
                    @endif

                    {{-- Minutes (admin can edit) --}}
                    @if($exec->isAdmin())
                    <details class="mt-1">
                        <summary class="text-xs font-bold text-[#006664] cursor-pointer hover:underline">
                            {{ $m->minutes ? 'Edit Minutes' : 'Add Minutes' }}
                        </summary>
                        <form method="POST" action="{{ route('aeris.emeetings.minutes', $m) }}" class="mt-3 space-y-2">
                            @csrf @method('PATCH')
                            <textarea name="minutes" rows="4"
                                      class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none resize-none"
                                      placeholder="Meeting minutes…">{{ $m->minutes }}</textarea>
                            <button type="submit" class="px-4 py-2 text-xs font-bold bg-[#006664] text-white rounded-xl hover:opacity-90">Save Minutes</button>
                        </form>
                    </details>
                    @elseif($m->minutes)
                    <div class="bg-teal-50 rounded-xl p-3">
                        <p class="text-xs font-bold text-teal-600 uppercase tracking-wider mb-1">Minutes</p>
                        <p class="text-sm text-slate-700 whitespace-pre-line">{{ $m->minutes }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-14 text-center text-slate-400">
                <i class="fas fa-handshake text-4xl mb-3 opacity-30 block"></i>
                No meetings found.
            </div>
            @endforelse
            <div>{{ $meetings->links() }}</div>
        </div>
    </div>
</div>
@endsection
