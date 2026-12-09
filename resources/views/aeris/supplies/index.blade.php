@extends('layouts.components')
@section('title', 'Supplies & Borrowing')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <h1 class="text-2xl font-extrabold text-slate-800 mb-6">Supplies & Borrowing</h1>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">{{ session($k) }}</div>
    @endif
    @endforeach

    @php $exec = $isExec ? Auth::guard('executive')->user() : null; @endphp

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Add supply (admin) --}}
        @if($isExec && $exec->isAdmin())
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-5">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-plus-circle text-[#006664]"></i> Add Supply Item
            </h2>
            <form method="POST" action="{{ route('aeris.supplies.store') }}" class="space-y-3">
                @csrf
                @foreach([['name','Name *','text',true],['category','Category','text',false],['unit','Unit','text',false]] as [$n,$l,$t,$r])
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">{{ $l }}</label>
                    <input type="{{ $t }}" name="{{ $n }}" {{ $r?'required':'' }} class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                @endforeach
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Quantity *</label>
                    <input type="number" name="quantity" required min="0" value="0" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">Add</button>
            </form>
        </div>
        @endif

        {{-- Supply catalogue --}}
        <div class="{{ ($isExec && $exec->isAdmin()) ? 'lg:col-span-3' : 'lg:col-span-4' }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
                @foreach($supplies as $sup)
                <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-5">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div>
                            <h3 class="font-extrabold text-slate-800 text-sm">{{ $sup->name }}</h3>
                            @if($sup->category)<span class="text-[.65rem] font-bold uppercase tracking-wider bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">{{ $sup->category }}</span>@endif
                        </div>
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full flex-shrink-0 {{ $sup->quantity>0?'bg-emerald-50 text-emerald-700 border border-emerald-200':'bg-red-50 text-red-600 border border-red-200' }}">
                            {{ $sup->quantity }} {{ $sup->unit }}
                        </span>
                    </div>
                    @if($sup->quantity > 0)
                    <button onclick="document.getElementById('req-{{ $sup->id }}').classList.toggle('hidden')"
                            class="mt-3 text-xs font-bold px-3 py-1.5 bg-gradient-to-r from-[#006664] to-[#00a896] text-white rounded-lg hover:opacity-90 transition">
                        Request
                    </button>
                    <form id="req-{{ $sup->id }}" method="POST" action="{{ route('aeris.supplies.request', $sup) }}" class="hidden mt-3 space-y-2">
                        @csrf
                        <input type="number" name="quantity_requested" min="1" max="{{ $sup->quantity }}" value="1" required
                               class="w-full border border-slate-200 rounded-xl px-3 py-1.5 text-sm focus:ring-1 focus:ring-[#006664] outline-none">
                        <input type="text" name="purpose" placeholder="Purpose (optional)"
                               class="w-full border border-slate-200 rounded-xl px-3 py-1.5 text-sm focus:ring-1 focus:ring-[#006664] outline-none">
                        <button type="submit" class="w-full text-xs font-bold py-1.5 bg-[#006664] text-white rounded-xl hover:opacity-90">Submit Request</button>
                    </form>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- Admin: all requests --}}
            @if($isExec && $exec->isAdmin() && $allRequests)
            <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden mb-6">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h2 class="text-base font-extrabold text-slate-800">All Requests</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left">Item</th>
                                <th class="px-4 py-3 text-left">Requester</th>
                                <th class="px-4 py-3 text-center">Qty</th>
                                <th class="px-4 py-3 text-left">Purpose</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($allRequests as $sr)
                            @php $sc = ['pending'=>'amber','approved'=>'emerald','rejected'=>'red','returned'=>'slate'][$sr->status]??'slate'; @endphp
                            <tr class="hover:bg-teal-50/30">
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $sr->supply->name }}</td>
                                <td class="px-4 py-3 text-xs text-slate-500">
                                    @if($sr->student) {{ $sr->student->firstname_en }} {{ $sr->student->lastname_en }}
                                    @elseif($sr->executive) {{ $sr->executive->name }} @else — @endif
                                </td>
                                <td class="px-4 py-3 text-center font-bold">{{ $sr->quantity_requested }}</td>
                                <td class="px-4 py-3 text-xs text-slate-400">{{ $sr->purpose ?: '—' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <form method="POST" action="{{ route('aeris.supplies.update', $sr) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="text-xs border border-{{ $sc }}-200 rounded-lg px-2 py-1 bg-{{ $sc }}-50 text-{{ $sc }}-700 font-bold outline-none">
                                            @foreach(['pending','approved','rejected','returned'] as $s)
                                            <option value="{{ $s }}" {{ $sr->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No requests.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3">{{ $allRequests->links() }}</div>
            </div>
            @endif

            {{-- My requests --}}
            @if($myRequests->count())
            <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h2 class="text-base font-extrabold text-slate-800">My Requests</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($myRequests as $mr)
                    @php $mc = ['pending'=>'amber','approved'=>'emerald','rejected'=>'red','returned'=>'slate'][$mr->status]??'slate'; @endphp
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-slate-800 text-sm">{{ $mr->supply->name }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">Qty: {{ $mr->quantity_requested }} · {{ $mr->created_at->format('j M Y') }}</p>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-{{ $mc }}-50 text-{{ $mc }}-700 border border-{{ $mc }}-200">{{ ucfirst($mr->status) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
