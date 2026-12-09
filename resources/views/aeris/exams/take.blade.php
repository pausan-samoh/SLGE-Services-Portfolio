@extends('layouts.components')
@section('title', 'Take Exam — ' . $exam->title)
@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <div class="bg-white/90 backdrop-blur border border-white/60 rounded-2xl shadow-lg p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800">{{ $exam->title }}</h1>
                <p class="text-sm text-slate-400 mt-0.5">
                    <i class="far fa-clock mr-1"></i>{{ $exam->time_limit_minutes }} minutes
                    · {{ $questions->count() }} questions
                </p>
            </div>
            <div id="timer" class="text-2xl font-extrabold text-[#006664] font-mono"></div>
        </div>

        <form method="POST" action="{{ route('aeris.exams.submit', $exam) }}" id="exam-form">
            @csrf
            <div class="space-y-6">
                @foreach($questions as $i => $q)
                <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200">
                    <p class="font-bold text-slate-800 mb-3">{{ $i+1 }}. {{ $q->question }}</p>
                    <div class="space-y-2">
                        @foreach(['a','b','c','d'] as $opt)
                        @if($q->{"choice_{$opt}"})
                        <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-white hover:border-[#006664] transition">
                            <input type="radio" name="answer_{{ $q->id }}" value="{{ $opt }}" class="accent-[#006664]" required>
                            <span class="text-sm text-slate-700">{{ strtoupper($opt) }}. {{ $q->{"choice_{$opt}"} }}</span>
                        </label>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
            <button type="submit" class="w-full mt-8 bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-3.5 rounded-xl hover:opacity-90 transition">
                Submit Exam
            </button>
        </form>
    </div>
</div>

<script>
(function () {
    var total = {{ $exam->time_limit_minutes }} * 60;
    var el = document.getElementById('timer');
    var t = setInterval(function () {
        total--;
        var m = Math.floor(total / 60);
        var s = total % 60;
        el.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        if (total <= 60) el.style.color = '#ef4444';
        if (total <= 0) { clearInterval(t); document.getElementById('exam-form').submit(); }
    }, 1000);
})();
</script>
@endsection
