@extends('layouts.components')
@section('title', 'Signature & PIN')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-2xl font-extrabold text-slate-800 mb-6">Signature & PIN</h1>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">{{ session($k) }}</div>
    @endif
    @endforeach

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        {{-- Current signature --}}
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4">Current Signature</h2>
            @if($signature && $signature->signature_file)
            <img src="{{ route('aeris.signatures.image') }}" alt="Signature"
                 class="w-full h-32 object-contain border border-slate-200 rounded-xl bg-white">
            <p class="text-xs text-slate-400 mt-2">PIN is set ✓</p>
            @else
            <div class="w-full h-32 border-2 border-dashed border-slate-200 rounded-xl flex items-center justify-center text-slate-400">
                <p class="text-sm">No signature uploaded</p>
            </div>
            @endif
        </div>

        {{-- Upload form --}}
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4">{{ $signature ? 'Update' : 'Upload' }} Signature</h2>
            <form method="POST" action="{{ route('aeris.signatures.store') }}" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Signature Image *</label>
                    <input type="file" name="signature_file" required accept="image/*"
                           class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#006664]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">4-Digit PIN *</label>
                    <input type="password" name="pin" required maxlength="4" pattern="\d{4}" placeholder="••••"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm tracking-widest focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Confirm PIN *</label>
                    <input type="password" name="pin_confirmation" required maxlength="4" pattern="\d{4}" placeholder="••••"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm tracking-widest focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">
                    Save
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
