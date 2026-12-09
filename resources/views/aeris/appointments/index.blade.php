@extends('layouts.components')
@section('title', 'Appointments')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">

    {{-- ── Header ── --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800">Appointments</h1>
            <p class="text-sm text-slate-400 mt-0.5">
                @if($isExec) Manage your consultation slots @else Book a slot with your lecturer @endif
            </p>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-semibold">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-semibold">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
    @endif

    @if($isExec)
    {{-- ═══════ EXEC / LECTURER VIEW ═══════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Create slot form --}}
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6">
            <h2 class="text-base font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-plus-circle text-[#006664]"></i> Create Slot
            </h2>
            <form method="POST" action="{{ route('aeris.appointments.store') }}" class="space-y-4">
                @csrf
                @if(isset($isAdmin) && $isAdmin)
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Lecturer</label>
                    <select name="lecturer_exec_id" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                        @foreach($lecturers as $l)
                        <option value="{{ $l->id }}">{{ $l->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Date</label>
                    <input type="date" name="appointment_day" required min="{{ date('Y-m-d') }}"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Start</label>
                        <input type="time" name="start_time" required
                               class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">End</label>
                        <input type="time" name="end_time" required
                               class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Note (optional)</label>
                    <textarea name="meeting_detail" rows="2"
                              class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none resize-none"></textarea>
                </div>
                <button type="submit"
                        class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl hover:opacity-90 transition text-sm">
                    Create Slot
                </button>
            </form>
        </div>

        {{-- Slot list --}}
        <div class="lg:col-span-2 bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
                <i class="fas fa-calendar-alt text-[#006664]"></i>
                <h2 class="text-base font-extrabold text-slate-800">{{ isset($isAdmin) && $isAdmin ? 'All Slots' : 'My Slots' }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            @if(isset($isAdmin) && $isAdmin)<th class="px-4 py-3 text-left">Lecturer</th>@endif
                            <th class="px-4 py-3 text-left">Date</th>
                            <th class="px-4 py-3 text-left">Time</th>
                            <th class="px-4 py-3 text-left">Student</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($mySlots as $slot)
                        <tr class="hover:bg-teal-50/40">
                            @if(isset($isAdmin) && $isAdmin)
                            <td class="px-4 py-3 font-semibold text-slate-700">{{ $slot->lecturer->full_name ?? '—' }}</td>
                            @endif
                            <td class="px-4 py-3">{{ $slot->appointment_day->format('j M Y') }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ substr($slot->start_time,0,5) }} – {{ substr($slot->end_time,0,5) }}</td>
                            <td class="px-4 py-3 text-slate-500">
                                @if($slot->student)
                                    {{ $slot->student->prefix_en }} {{ $slot->student->firstname_en }} {{ $slot->student->lastname_en }}
                                @else —
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @php $colors = ['available'=>'emerald','booked'=>'amber','approved'=>'sky','cancelled'=>'red']; $c = $colors[$slot->status] ?? 'slate'; @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-{{ $c }}-50 text-{{ $c }}-700 border border-{{ $c }}-200">
                                    {{ ucfirst($slot->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if($slot->status === 'booked')
                                    <form method="POST" action="{{ route('aeris.appointments.approve', $slot) }}">@csrf
                                        <button class="text-xs font-bold text-emerald-600 hover:underline">Approve</button>
                                    </form>
                                    @endif
                                    <form method="POST" action="{{ route('aeris.appointments.destroy', $slot) }}">@csrf @method('DELETE')
                                        <button class="text-xs font-bold text-red-500 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">No slots yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @else
    {{-- ═══════ STUDENT VIEW ═══════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- My bookings --}}
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2">
                <i class="fas fa-bookmark text-[#006664]"></i>
                <h2 class="text-base font-extrabold text-slate-800">My Bookings</h2>
            </div>
            @forelse($myBookings as $bk)
            <div class="px-5 py-4 border-b border-slate-50">
                <p class="font-bold text-slate-800 text-sm">{{ $bk->lecturer->full_name ?? '—' }}</p>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $bk->appointment_day->format('j M Y') }}
                    · {{ substr($bk->start_time,0,5) }} – {{ substr($bk->end_time,0,5) }}
                </p>
                <div class="mt-1.5">
                    @php $c2 = ['booked'=>'amber','approved'=>'emerald'][$bk->status] ?? 'slate'; @endphp
                    <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-{{ $c2 }}-50 text-{{ $c2 }}-700 border border-{{ $c2 }}-200">
                        {{ ucfirst($bk->status) }}
                    </span>
                </div>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-slate-400 text-sm">No bookings yet.</div>
            @endforelse
        </div>

        {{-- Available slots grouped by department --}}
        <div class="lg:col-span-2 space-y-5">
            @forelse($slots as $dept => $deptSlots)
            <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3 bg-gradient-to-r from-[#006664]/10 to-transparent border-b border-slate-100">
                    <h3 class="text-sm font-extrabold text-[#006664]">{{ $dept }}</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($deptSlots as $slot)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-teal-50/30">
                        <div>
                            <p class="font-bold text-slate-800 text-sm">{{ $slot->lecturer->full_name ?? '—' }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $slot->appointment_day->format('l, j M Y') }}
                                · {{ substr($slot->start_time,0,5) }} – {{ substr($slot->end_time,0,5) }}
                            </p>
                            @if($slot->meeting_detail)
                            <p class="text-xs text-slate-400 mt-0.5 italic">{{ $slot->meeting_detail }}</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('aeris.appointments.book', $slot) }}">@csrf
                            <button class="flex-shrink-0 px-4 py-2 text-xs font-bold text-white bg-gradient-to-r from-[#006664] to-[#00a896] rounded-xl hover:opacity-90 transition">
                                Book
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-10 text-center text-slate-400">
                <i class="fas fa-calendar-times text-3xl mb-3 opacity-40"></i>
                <p class="font-semibold">No available slots at this time.</p>
            </div>
            @endforelse
        </div>
    </div>
    @endif
</div>
@endsection
