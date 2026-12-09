@extends('layouts.components')
@section('title', 'Library')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-extrabold text-slate-800">Library</h1>
        <a href="{{ route('aeris.library.history') }}" class="text-sm font-bold text-[#006664] hover:underline">
            <i class="fas fa-history mr-1"></i> Borrowing History
        </a>
    </div>

    @foreach(['success','error'] as $k)
    @if(session($k))
    <div class="mb-4 p-4 rounded-xl text-sm font-semibold border {{ $k==='success'?'bg-emerald-50 border-emerald-200 text-emerald-700':'bg-red-50 border-red-200 text-red-700' }}">
        {{ session($k) }}
    </div>
    @endif
    @endforeach

    {{-- Search --}}
    <form method="GET" action="{{ route('aeris.library.index') }}" class="mb-6">
        <div class="relative max-w-md">
            <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" name="q" value="{{ $search }}" placeholder="Search by title, author, ISBN…"
                   class="w-full pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-[#006664] outline-none bg-white/80">
        </div>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Add book (admin) --}}
        @if($isExec && Auth::guard('executive')->user()->isAdmin())
        <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm p-5">
            <h2 class="text-sm font-extrabold text-slate-800 mb-4 flex items-center gap-2">
                <i class="fas fa-plus-circle text-[#006664]"></i> Add Book
            </h2>
            <form method="POST" action="{{ route('aeris.library.store') }}" class="space-y-3">
                @csrf
                @foreach([['title','Title *','text',true],['author','Author','text',false],['isbn','ISBN','text',false],['category','Category','text',false]] as [$n,$l,$t,$r])
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">{{ $l }}</label>
                    <input type="{{ $t }}" name="{{ $n }}" {{ $r?'required':'' }}
                           class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                @endforeach
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Copies *</label>
                    <input type="number" name="total_copies" required min="1" value="1"
                           class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-[#006664] outline-none">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-[#006664] to-[#00a896] text-white font-bold py-2.5 rounded-xl text-sm hover:opacity-90 transition">
                    Add Book
                </button>
            </form>
        </div>
        @endif

        {{-- Book grid --}}
        <div class="{{ $isExec && Auth::guard('executive')->user()->isAdmin() ? 'lg:col-span-3' : 'lg:col-span-4' }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                @forelse($books as $book)
                <div class="bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
                    <div class="p-5">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <div class="min-w-0">
                                <h3 class="font-extrabold text-slate-800 text-sm leading-snug line-clamp-2">{{ $book->title }}</h3>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $book->author ?: 'Unknown author' }}</p>
                            </div>
                            <span class="flex-shrink-0 text-xs font-bold px-2 py-0.5 rounded-full {{ $book->available_copies > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-600 border border-red-200' }}">
                                {{ $book->available_copies }}/{{ $book->total_copies }}
                            </span>
                        </div>
                        @if($book->category)
                        <span class="text-[.65rem] font-bold uppercase tracking-wider bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">{{ $book->category }}</span>
                        @endif

                        <div class="mt-4 flex gap-2 flex-wrap">
                            @if($book->available_copies > 0)
                            <button onclick="document.getElementById('borrow-{{ $book->id }}').classList.toggle('hidden')"
                                    class="text-xs font-bold px-3 py-1.5 bg-gradient-to-r from-[#006664] to-[#00a896] text-white rounded-lg hover:opacity-90 transition">
                                Borrow
                            </button>
                            @endif
                            @if($isExec && Auth::guard('executive')->user()->isAdmin())
                            <form method="POST" action="{{ route('aeris.library.destroy', $book) }}">@csrf @method('DELETE')
                                <button class="text-xs font-bold px-3 py-1.5 border border-red-300 text-red-500 rounded-lg hover:bg-red-50 transition">Delete</button>
                            </form>
                            @endif
                        </div>

                        {{-- Borrow form (hidden) --}}
                        <form id="borrow-{{ $book->id }}" method="POST" action="{{ route('aeris.library.borrow', $book) }}"
                              class="hidden mt-3 flex gap-2 items-end">
                            @csrf
                            <div class="flex-1">
                                <label class="block text-xs text-slate-400 mb-1">Return by</label>
                                <input type="date" name="due_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       class="w-full border border-slate-200 rounded-lg px-2 py-1.5 text-xs focus:ring-1 focus:ring-[#006664] outline-none">
                            </div>
                            <button type="submit" class="text-xs font-bold px-3 py-2 bg-[#006664] text-white rounded-lg hover:opacity-90 transition flex-shrink-0">
                                Confirm
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="col-span-3 py-14 text-center text-slate-400">
                    <i class="fas fa-book text-4xl mb-3 opacity-30 block"></i>
                    No books found{{ $search ? ' for "'.$search.'"' : '' }}.
                </div>
                @endforelse
            </div>
            <div class="mt-5">{{ $books->links() }}</div>

            {{-- Active borrowings (admin) --}}
            @if($isExec && Auth::guard('executive')->user()->isAdmin() && count($myBorrowings))
            <div class="mt-8 bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h2 class="text-base font-extrabold text-slate-800">Active Borrowings</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3 text-left">Book</th>
                                <th class="px-4 py-3 text-left">Borrower</th>
                                <th class="px-4 py-3 text-left">Due Date</th>
                                <th class="px-4 py-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($myBorrowings as $br)
                            <tr class="hover:bg-teal-50/30 {{ $br->isOverdue() ? 'bg-red-50/40' : '' }}">
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $br->book->title }}</td>
                                <td class="px-4 py-3 text-slate-500 text-xs">
                                    @if($br->student) {{ $br->student->firstname_en }} {{ $br->student->lastname_en }}
                                    @elseif($br->executive) {{ $br->executive->name }} @else — @endif
                                </td>
                                <td class="px-4 py-3 {{ $br->isOverdue()?'text-red-600 font-bold':'text-slate-500' }}">
                                    {{ $br->due_date->format('j M Y') }}
                                    @if($br->isOverdue())<span class="text-xs ml-1">(Overdue)</span>@endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <form method="POST" action="{{ route('aeris.library.return', $br) }}">@csrf
                                        <button class="text-xs font-bold px-3 py-1 bg-emerald-600 text-white rounded-lg hover:opacity-90">Return</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- My borrowings (student) --}}
            @if(!$isExec && count($myBorrowings))
            <div class="mt-8 bg-white/85 backdrop-blur border border-white/60 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h2 class="text-base font-extrabold text-slate-800">My Borrowed Books</h2>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($myBorrowings as $br)
                    <div class="px-5 py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-bold text-slate-800 text-sm">{{ $br->book->title }}</p>
                            <p class="text-xs text-slate-400 mt-0.5">Due: {{ $br->due_date->format('j M Y') }}
                                @if($br->isOverdue())<span class="text-red-500 font-bold ml-1">Overdue</span>@endif
                            </p>
                        </div>
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full
                            {{ $br->status==='active' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-500' }}">
                            {{ ucfirst($br->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
