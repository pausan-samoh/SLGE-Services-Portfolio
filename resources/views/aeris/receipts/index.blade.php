@extends('layouts.components')
@section('title', 'Financial Docs')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <h1 class="text-2xl font-extrabold text-slate-800 mb-6">Financial Docs</h1>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">{{ session($k) }}</div>
    @endif
    @endforeach

    {{-- Summary tiles --}}
    @if($summary->count())
    <div class="grid grid-cols-3 gap-4 mb-6">
        @foreach($summary as $s)
        @php $c = ['income'=>'emerald','expense'=>'red','other'=>'sky'][$s->category]??'slate'; @endphp
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-5 text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-{{ $c }}-600 mb-1">{{ ucfirst($s->category) }}</p>
            <p class="text-2xl font-extrabold text-slate-800">฿{{ number_format($s->total,2) }}</p>
        </div>
        @endforeach
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        {{-- Create form --}}
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-5">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-[#006664]"></i> New Receipt
            </h2>
            <form method="POST" action="{{ route('aeris.receipts.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Recipient</label>
                    <input type="text" name="recipient_name" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Amount (฿) *</label>
                    <input type="number" name="amount" required min="0" step="0.01" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Category *</label>
                    <select name="category" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Purpose</label>
                    <input type="text" name="purpose" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Date *</label>
                    <input type="date" name="receipt_date" required value="{{ date('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Attachment</label>
                    <input type="file" name="file" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#006664]">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">Create</button>
            </form>
        </div>

        {{-- Table --}}
        <div class="lg:col-span-3 bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left">Receipt No.</th>
                            <th class="px-4 py-3 text-left">Recipient</th>
                            <th class="px-4 py-3 text-right">Amount</th>
                            <th class="px-4 py-3 text-center">Category</th>
                            <th class="px-4 py-3 text-left">Purpose</th>
                            <th class="px-4 py-3 text-left">Date</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($receipts as $r)
                        @php $rc = ['income'=>'emerald','expense'=>'red','other'=>'sky'][$r->category]??'slate'; @endphp
                        <tr class="hover:bg-teal-50/30">
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $r->receipt_number }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-700">{{ $r->recipient_name ?: '—' }}</td>
                            <td class="px-4 py-3 text-right font-bold {{ $r->category==='expense'?'text-red-600':'text-emerald-600' }}">฿{{ number_format($r->amount,2) }}</td>
                            <td class="px-4 py-3 text-center"><span class="text-xs font-bold px-2 py-0.5 rounded-full bg-{{ $rc }}-50 text-{{ $rc }}-700 border border-{{ $rc }}-200">{{ ucfirst($r->category) }}</span></td>
                            <td class="px-4 py-3 text-slate-500 text-xs">{{ $r->purpose ?: '—' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-400 whitespace-nowrap">{{ $r->receipt_date->format('j M Y') }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if($r->file_path)<a href="{{ Storage::url($r->file_path) }}" target="_blank" class="text-xs font-bold text-[#006664] hover:underline"><i class="fas fa-download mr-1"></i>File</a>@endif
                                    <form method="POST" action="{{ route('aeris.receipts.destroy', $r) }}">@csrf @method('DELETE')
                                        <button class="text-xs font-bold text-red-500 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No receipts yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3">{{ $receipts->links() }}</div>
        </div>
    </div>
</div>
@endsection
