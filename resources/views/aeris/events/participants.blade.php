@extends('layouts.components')
@section('title', 'Participants — ' . $event->title)
@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('aeris.events.index') }}" class="text-sm text-[#006664] hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Events
        </a>
        <span class="text-slate-300">/</span>
        <h1 class="text-xl font-extrabold text-slate-800">{{ $event->title }}</h1>
    </div>

    <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-extrabold text-slate-800">Participants ({{ $checkins->count() }})</h2>
            <span class="text-sm text-slate-400">{{ $event->event_date->format('j M Y') }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Type</th>
                        <th class="px-4 py-3 text-left">Check-in Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($checkins as $i => $ci)
                    <tr class="hover:bg-teal-50/30">
                        <td class="px-4 py-3 text-slate-400">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-700">
                            @if($ci->student)
                                {{ $ci->student->prefix_en }} {{ $ci->student->firstname_en }} {{ $ci->student->lastname_en }}
                            @elseif($ci->executive)
                                {{ $ci->executive->full_name }}
                            @else —
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $ci->student_abroad_id ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                {{ $ci->student_abroad_id ? 'Student' : 'Staff' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-400">{{ $ci->checkin_time }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-slate-400">No participants yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
