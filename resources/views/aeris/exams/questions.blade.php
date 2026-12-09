@extends('layouts.components')
@section('title', 'Questions — ' . $exam->title)
@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('aeris.exams.index') }}" class="text-sm text-[#006664] hover:underline"><i class="fas fa-arrow-left mr-1"></i> Exams</a>
        <span class="text-slate-300">/</span>
        <h1 class="text-xl font-extrabold text-slate-800">{{ $exam->title }} — Questions</h1>
    </div>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">{{ session($k) }}</div>
    @endif
    @endforeach

    {{-- Add question --}}
    <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6 mb-6">
        <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
            <i class="fas fa-plus-circle text-[#006664]"></i> Add Question
        </h2>
        <form method="POST" action="{{ route('aeris.exams.questions.store', $exam) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Question *</label>
                <textarea name="question" required rows="2" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none resize-none"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                @foreach(['a'=>'Choice A *','b'=>'Choice B *','c'=>'Choice C','d'=>'Choice D'] as $opt => $lbl)
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">{{ $lbl }}</label>
                    <input type="text" name="choice_{{ $opt }}" {{ in_array($opt,['a','b'])?'required':'' }}
                           class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                @endforeach
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Correct Answer *</label>
                    <select name="correct_answer" required class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                        @foreach(['a','b','c','d'] as $o)<option value="{{ $o }}">{{ strtoupper($o) }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Points *</label>
                    <input type="number" name="points" required min="1" value="1" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">Add Question</button>
        </form>
    </div>

    {{-- Question list --}}
    <div class="space-y-3">
        @forelse($questions as $i => $q)
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-5 flex items-start justify-between gap-4">
            <div class="flex-1 min-w-0">
                <p class="font-bold text-slate-800 text-sm">{{ $i+1 }}. {{ $q->question }}</p>
                <div class="grid grid-cols-2 gap-1 mt-2">
                    @foreach(['a','b','c','d'] as $o)
                    @if($q->{"choice_{$o}"})
                    <p class="text-xs {{ $q->correct_answer===$o?'text-emerald-600 font-extrabold':'text-slate-500' }}">
                        {{ strtoupper($o) }}. {{ $q->{"choice_{$o}"} }} {{ $q->correct_answer===$o?'✓':'' }}
                    </p>
                    @endif
                    @endforeach
                </div>
                <p class="text-xs text-slate-400 mt-1">{{ $q->points }} pt{{ $q->points>1?'s':'' }}</p>
            </div>
            <form method="POST" action="{{ route('aeris.exams.questions.destroy', $q) }}">@csrf @method('DELETE')
                <button class="text-xs font-bold text-red-500 hover:underline flex-shrink-0">Delete</button>
            </form>
        </div>
        @empty
        <div class="py-10 text-center text-slate-400">No questions yet.</div>
        @endforelse
    </div>
</div>
@endsection
