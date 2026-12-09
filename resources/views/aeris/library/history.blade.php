@extends('layouts.components')
@section('title', 'Borrowing History')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('aeris.library.index') }}" class="text-sm text-[#006664] hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Library
        </a>
        <span class="text-slate-300">/</span>
        <h1 class="text-xl font-extrabold text-slate-800">Borrowing History</h1>
    </div>

    <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left">Book</th>
                        <th class="px-4 py-3 text-left">Borrowed</th>
                        <th class="px-4 py-3 text-left">Due</th>
                        <th class="px-4 py-3 text-left">Returned</th>
                        <th class="px-4 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($borrowings as $br)
                    @php $oc = ['active'=>'amber','returned'=>'emerald','overdue'=>'red'][$br->status] ?? 'slate'; @endphp
                    <tr class="hover:bg-teal-50/30">
                        <td class="px-4 py-3 font-semibold text-slate-700">{{ $br->book->title }}</td>
                        <td class="px-4 py-3 text-slate-500 text-xs">{{ \Carbon\Carbon::parse($br->borrow_date)->format('j M Y') }}</td>
                        <td class="px-4 py-3 text-xs {{ $br->isOverdue()?'text-red-600 font-bold':'text-slate-500' }}">{{ $br->due_date->format('j M Y') }}</td>
                        <td class="px-4 py-3 text-xs text-slate-400">{{ $br->return_date ? $br->return_date->format('j M Y') : '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-{{ $oc }}-50 text-{{ $oc }}-700 border border-{{ $oc }}-200">
                                {{ ucfirst($br->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">No borrowing history.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $borrowings->links() }}</div>
    </div>
</div>
@endsection
