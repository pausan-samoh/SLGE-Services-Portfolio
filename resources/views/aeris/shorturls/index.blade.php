@extends('layouts.components')
@section('title', 'Short URLs')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <h1 class="text-2xl font-extrabold text-slate-800 mb-6">Short URLs</h1>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">{{ session($k) }}</div>
    @endif
    @endforeach

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-6">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-link text-[#006664]"></i> Create Short URL
            </h2>
            <form method="POST" action="{{ route('aeris.shorturls.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Target URL *</label>
                    <input type="url" name="target_url" required placeholder="https://example.com/very-long-url"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Custom Slug (optional)</label>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-slate-400 flex-shrink-0">/r/</span>
                        <input type="text" name="slug" placeholder="my-link"
                               class="flex-1 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                    </div>
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">
                    Create
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left">Slug</th>
                            <th class="px-4 py-3 text-left">Target</th>
                            <th class="px-4 py-3 text-center">Clicks</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($urls as $url)
                        <tr class="hover:bg-teal-50/30">
                            <td class="px-4 py-3">
                                <a href="{{ route('aeris.r', $url->slug) }}" target="_blank"
                                   class="font-bold text-[#006664] hover:underline text-xs font-mono">
                                    /r/{{ $url->slug }}
                                </a>
                                @if($exec->isAdmin())
                                <p class="text-xs text-slate-400 mt-0.5">by {{ $url->creator->full_name ?? '—' }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500 truncate max-w-[200px]">{{ $url->target_url }}</td>
                            <td class="px-4 py-3 text-center font-bold text-slate-700">{{ number_format($url->click_count) }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="navigator.clipboard.writeText('{{ url('/r/'.$url->slug) }}')"
                                            class="text-xs font-bold text-[#006664] hover:underline">Copy</button>
                                    <form method="POST" action="{{ route('aeris.shorturls.destroy', $url) }}">@csrf @method('DELETE')
                                        <button class="text-xs font-bold text-red-500 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="px-4 py-10 text-center text-slate-400">No short URLs yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3">{{ $urls->links() }}</div>
        </div>
    </div>
</div>
@endsection
