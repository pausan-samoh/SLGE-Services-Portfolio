@extends('layouts.components')
@section('title', 'Results — ' . $exam->title)
@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('aeris.exams.index') }}" class="text-sm text-[#006664] hover:underline"><i class="fas fa-arrow-left mr-1"></i> Exams</a>
        <span class="text-slate-300">/</span>
        <h1 class="text-xl font-extrabold text-slate-800">{{ $exam->title }} — Results</h1>
    </div>

    <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Participant</th>
                        <th class="px-4 py-3 text-center">Score</th>
                        <th class="px-4 py-3 text-center">%</th>
                        <th class="px-4 py-3 text-left">Submitted</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($submissions as $i => $sub)
                    @php $pct = $sub->total_points > 0 ? round($sub->score / $sub->total_points * 100) : 0; @endphp
                    <tr class="hover:bg-teal-50/30">
                        <td class="px-4 py-3 text-slate-400">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-700">
                            @if($sub->student) {{ $sub->student->firstname_en }} {{ $sub->student->lastname_en }}
                            @elseif($sub->executive) {{ $sub->executive->full_name }}
                            @else — @endif
                        </td>
                        <td class="px-4 py-3 text-center font-bold text-slate-800">{{ $sub->score }}/{{ $sub->total_points }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $pct>=80?'bg-emerald-50 text-emerald-700':($pct>=60?'bg-amber-50 text-amber-700':'bg-red-50 text-red-600') }}">
                                {{ $pct }}%
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-400">{{ $sub->submitted_at->format('j M Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">No submissions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $submissions->links() }}</div>
    </div>
</div>
@endsection
