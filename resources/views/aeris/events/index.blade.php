@extends('layouts.components')
@section('title', 'Events & Check-in')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-extrabold text-slate-800">Events & Check-in</h1>
    </div>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">
        {{ session($k) }}
    </div>
    @endif
    @endforeach

    @if($isExec && Auth::guard('executive')->user()->isAdmin())
    {{-- Create event form --}}
    <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6 mb-6">
        <h2 class="text-base font-extrabold text-slate-800 mb-4 flex items-center gap-2">
            <i class="fas fa-calendar-plus text-[#006664]"></i> Create Event
        </h2>
        <form method="POST" action="{{ route('aeris.events.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @csrf
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Title *</label>
                <input type="text" name="title" required class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Date *</label>
                <input type="date" name="event_date" required class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Start Time</label>
                <input type="time" name="start_time" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">End Time</label>
                <input type="time" name="end_time" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Location</label>
                <input type="text" name="location" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none resize-none"></textarea>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl hover:opacity-90 transition text-sm">
                    Create
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- Event cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($events as $ev)
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
            <div class="bg-gradient-to-r from-[#006664]/10 to-transparent px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                <p class="text-xs font-extrabold text-[#006664] uppercase tracking-wider">
                    {{ $ev->event_date->format('j M Y') }}
                </p>
                <span class="text-xs text-slate-400">{{ $ev->checkins->count() }} attendees</span>
            </div>
            <div class="p-5">
                <h3 class="font-extrabold text-slate-800 mb-1">{{ $ev->title }}</h3>
                @if($ev->location)
                <p class="text-xs text-slate-500 flex items-center gap-1.5 mb-1">
                    <i class="fas fa-map-marker-alt text-slate-400"></i>{{ $ev->location }}
                </p>
                @endif
                @if($ev->start_time)
                <p class="text-xs text-slate-500 flex items-center gap-1.5 mb-2">
                    <i class="far fa-clock text-slate-400"></i>
                    {{ substr($ev->start_time,0,5) }}{{ $ev->end_time ? ' – '.substr($ev->end_time,0,5) : '' }}
                </p>
                @endif
                @if($ev->description)
                <p class="text-xs text-slate-400 mb-3 line-clamp-2">{{ $ev->description }}</p>
                @endif

                <div class="flex items-center gap-2 flex-wrap">
                    <form method="POST" action="{{ route('aeris.events.checkin', $ev) }}">@csrf
                        <button class="text-xs font-bold px-3 py-1.5 bg-gradient-to-r from-[#006664] to-[#00a896] text-white rounded-lg hover:opacity-90 transition">
                            Check-in
                        </button>
                    </form>
                    @if($isExec && Auth::guard('executive')->user()->isAdmin())
                    <a href="{{ route('aeris.events.participants', $ev) }}"
                       class="text-xs font-bold px-3 py-1.5 border border-[#006664] text-[#006664] rounded-lg hover:bg-teal-50 transition">
                        Participants
                    </a>
                    <form method="POST" action="{{ route('aeris.events.destroy', $ev) }}">@csrf @method('DELETE')
                        <button class="text-xs font-bold px-3 py-1.5 border border-red-300 text-red-500 rounded-lg hover:bg-red-50 transition">
                            Delete
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 py-16 text-center text-slate-400">
            <i class="fas fa-calendar-times text-4xl mb-3 opacity-30 block"></i>
            No events yet.
        </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $events->links() }}</div>
</div>
@endsection
