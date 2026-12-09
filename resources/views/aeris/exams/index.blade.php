@extends('layouts.components')
@section('title', 'Examinations')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <h1 class="text-2xl font-extrabold text-slate-800 mb-6">Examinations</h1>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">{{ session($k) }}</div>
    @endif
    @endforeach

    @php $exec = $isExec ? Auth::guard('executive')->user() : null; @endphp

    @if($isExec && $exec->isAdmin())
    {{-- Create form --}}
    <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6 mb-6">
        <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
            <i class="fas fa-plus-circle text-[#006664]"></i> Create Exam
        </h2>
        <form method="POST" action="{{ route('aeris.exams.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @csrf
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Title *</label>
                <input type="text" name="title" required class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Time Limit (min) *</label>
                <input type="number" name="time_limit_minutes" required min="1" value="60" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Start At</label>
                <input type="datetime-local" name="start_at" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">End At</label>
                <input type="datetime-local" name="end_at" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">Create</button>
            </div>
        </form>
    </div>
    @endif

    {{-- Exam cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($exams as $exam)
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $exam->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                    {{ $exam->is_active ? 'Active' : 'Inactive' }}
                </span>
                <span class="text-xs text-slate-400">{{ $exam->questions_count ?? 0 }} questions</span>
            </div>
            <div class="p-5">
                <h3 class="font-extrabold text-slate-800 mb-1">{{ $exam->title }}</h3>
                <p class="text-xs text-slate-500 mb-1">
                    <i class="far fa-clock mr-1"></i> {{ $exam->time_limit_minutes }} min
                </p>
                @if($exam->start_at)
                <p class="text-xs text-slate-400">{{ $exam->start_at->format('j M Y H:i') }} – {{ $exam->end_at?->format('j M Y H:i') ?? '—' }}</p>
                @endif

                <div class="flex flex-wrap gap-2 mt-4">
                    @if($exam->isAvailable())
                    <a href="{{ route('aeris.exams.take', $exam) }}"
                       class="text-xs font-bold px-3 py-1.5 bg-gradient-to-r from-[#006664] to-[#00a896] text-white rounded-lg hover:opacity-90 transition">
                        Take Exam
                    </a>
                    @endif
                    @if($isExec && $exec->isAdmin())
                    <a href="{{ route('aeris.exams.questions', $exam) }}"
                       class="text-xs font-bold px-3 py-1.5 border border-slate-300 text-slate-600 rounded-lg hover:bg-slate-50 transition">
                        Questions
                    </a>
                    <a href="{{ route('aeris.exams.results', $exam) }}"
                       class="text-xs font-bold px-3 py-1.5 border border-[#006664] text-[#006664] rounded-lg hover:bg-teal-50 transition">
                        Results ({{ $exam->submissions_count }})
                    </a>
                    <form method="POST" action="{{ route('aeris.exams.toggle', $exam) }}">@csrf @method('PATCH')
                        <button class="text-xs font-bold px-3 py-1.5 border border-amber-300 text-amber-600 rounded-lg hover:bg-amber-50 transition">
                            {{ $exam->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 py-16 text-center text-slate-400">
            <i class="fas fa-file-alt text-4xl mb-3 opacity-30 block"></i>
            No exams available.
        </div>
        @endforelse
    </div>
    <div class="mt-5">{{ $exams->links() }}</div>
</div>
@endsection
