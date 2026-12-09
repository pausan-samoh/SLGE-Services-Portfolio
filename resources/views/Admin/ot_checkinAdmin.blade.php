@extends('layouts.components')
@section('title', 'Check-in Management')

@section('content')
<style>
/* ── Glass surface ── */
.glass {
    background: rgba(255,255,255,.88);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.7);
    border-radius: 1.25rem;
}

/* ── Scroll-reveal ── */
.sr { opacity:0; transform:translateY(16px); transition:opacity .45s ease, transform .45s ease; }
.sr.in { opacity:1; transform:none; }

/* ── Status badge ── */
.badge {
    display:inline-flex; align-items:center; gap:.3rem;
    padding:.22rem .75rem; border-radius:999px;
    font-size:.7rem; font-weight:700; letter-spacing:.02em; white-space:nowrap;
}
.badge-approved { background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; }
.badge-pending  { background:#fefce8; color:#92400e; border:1px solid #fde68a; }
.badge-rejected { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }

/* ── Table row ── */
#checkin-tbody tr {
    transition: background .15s;
    border-bottom: 1px solid #f1f5f9;
}
#checkin-tbody tr:last-child { border-bottom: none; }
#checkin-tbody tr:hover { background: rgba(0,102,100,.03); }

/* ── Pagination button ── */
.pg-btn {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:36px; height:36px; padding:0 .5rem;
    border-radius:.625rem; font-size:.8rem; font-weight:700;
    border:1px solid #e2e8f0; background:#fff; color:#64748b;
    cursor:pointer; transition:all .18s; user-select:none;
}
.pg-btn:hover:not(.pg-disabled) { border-color:#006664; color:#006664; background:#f0fdfa; }
.pg-btn.pg-active { background:linear-gradient(135deg,#006664,#00a896); color:#fff; border-color:transparent; box-shadow:0 2px 8px rgba(0,102,100,.25); }
.pg-btn.pg-disabled { opacity:.4; cursor:default; }

/* ── Status select colours ── */
select.sel-approved { background:#f0fdf4; color:#166534; }
select.sel-pending  { background:#fefce8; color:#92400e; }
select.sel-rejected { background:#fef2f2; color:#991b1b; }

/* ── Search highlight ── */
mark.hl { background:#fef9c3; border-radius:2px; padding:0 2px; }
</style>

@php
    $total    = $checkins->count();
    $pending  = $checkins->where('status','pending')->count();
    $approved = $checkins->where('status','approved')->count();
    $rejected = $checkins->where('status','rejected')->count();
@endphp

<div class="container mx-auto px-4 sm:px-6 py-7 max-w-[1500px]">

    {{-- ── Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sr" style="transition-delay:.03s">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#006664] to-[#00a896] flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="fas fa-clipboard-check text-white text-sm"></i>
                </span>
                Check-in Management
            </h1>
            <p class="text-sm text-slate-400 mt-0.5 ml-11">Manage, approve, and export student check-ins</p>
        </div>

        {{-- Summary chips --}}
        <div class="flex flex-wrap gap-2">
            <span class="badge badge-pending text-xs px-3 py-1.5">
                <i class="fas fa-clock text-[.65rem]"></i> {{ number_format($pending) }} Pending
            </span>
            <span class="badge badge-approved text-xs px-3 py-1.5">
                <i class="fas fa-check-circle text-[.65rem]"></i> {{ number_format($approved) }} Approved
            </span>
            <span class="badge badge-rejected text-xs px-3 py-1.5">
                <i class="fas fa-times-circle text-[.65rem]"></i> {{ number_format($rejected) }} Rejected
            </span>
            <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                {{ number_format($total) }} Total
            </span>
        </div>
    </div>

    {{-- ── Toolbar ── --}}
    <div class="glass shadow-sm p-4 mb-5 sr" style="transition-delay:.08s">
        <div class="flex flex-col xl:flex-row gap-3 xl:items-center xl:justify-between">

            {{-- Search + Filter --}}
            <div class="flex flex-col sm:flex-row gap-3 flex-1">
                {{-- Live search (JS) --}}
                <div class="relative flex-1 max-w-xs">
                    <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none"></i>
                    <input id="live-search" type="text" placeholder="Search ID or Name…"
                           value="{{ request('search') }}"
                           class="w-full pl-10 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl bg-white/90
                                  focus:ring-2 focus:ring-[#006664] focus:border-[#006664] outline-none font-medium">
                </div>

                {{-- Server-side search --}}
                    <form action="{{ route('admin.otcheckin.search') }}" method="GET" class="flex gap-2">
                    <input type="hidden" id="server-search-val" name="search">
                    <button type="submit" id="server-search-btn"
                            class="flex items-center gap-1.5 px-4 py-2.5 text-sm font-bold text-white rounded-xl
                                   bg-gradient-to-r from-[#006664] to-[#00a896] hover:opacity-90 transition flex-shrink-0">
                        <i class="fas fa-search text-xs"></i> Search DB
                    </button>
                </form>

                {{-- Status filter --}}
                <form action="{{ route('admin.otcheckin.filterByStatus') }}" method="GET">
                    <div class="relative">
                        <i class="fas fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                        <select name="status" onchange="this.form.submit()"
                                class="pl-9 pr-8 py-2.5 text-sm font-bold border border-slate-200 rounded-xl
                                       bg-white/90 focus:ring-2 focus:ring-[#006664] outline-none cursor-pointer appearance-none text-slate-700"
                                style="min-width:150px">
                            <option value="" {{ !request('status') ? 'selected':'' }}>All Statuses</option>
                            <option value="pending"  {{ request('status')=='pending' ?'selected':'' }}>Pending</option>
                            <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
                            <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-[.6rem] pointer-events-none"></i>
                    </div>
                </form>
            </div>

            {{-- Bulk actions --}}
            <div class="flex flex-wrap items-center gap-2.5">
                {{-- Approve all --}}
                <form action="{{ route('admin.otcheckin.approveAll') }}" method="POST"
                      onsubmit="return confirm('Approve all pending check-ins?')">
                    @csrf
                    <button class="flex items-center gap-1.5 px-4 py-2.5 text-sm font-bold text-white rounded-xl
                                   bg-emerald-600 hover:bg-emerald-700 transition shadow-sm">
                        <i class="fas fa-check-double text-xs"></i> Approve All
                    </button>
                </form>

                {{-- Export group --}}
                <div class="flex items-center gap-1.5 bg-blue-50 p-1.5 rounded-xl border border-blue-100">
                    <form action="{{ route('admin.otcheckin.export') }}" method="GET">
                        <button class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-blue-600 bg-white hover:bg-blue-600 hover:text-white rounded-lg transition shadow-sm">
                            <i class="fas fa-file-export"></i> Pending
                        </button>
                    </form>
                    <form action="{{ route('admin.otcheckinAll.export') }}" method="GET">
                        <button class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition shadow-sm">
                            <i class="fas fa-file-csv"></i> All
                        </button>
                    </form>
                </div>

                {{-- Reset --}}
                <form action="{{ route('admin.otcheckin.resetCheckins') }}" method="POST"
                      onsubmit="return confirm('⚠️ DANGER: Reset all check-in statuses? Cannot be undone.')">
                    @csrf
                    <button class="flex items-center gap-1.5 px-4 py-2.5 text-sm font-bold text-red-600 rounded-xl
                                   bg-red-50 border border-red-200 hover:bg-red-600 hover:text-white hover:border-red-600 transition">
                        <i class="fas fa-sync-alt text-xs"></i> Reset
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ── Table ── --}}
    <div class="glass shadow-sm overflow-hidden sr" style="transition-delay:.13s">

        {{-- Table header row (counts + per-page) --}}
        <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100/80 flex-wrap gap-2">
            <p id="count-label" class="text-xs font-semibold text-slate-400">
                Showing <span id="count-from">1</span>–<span id="count-to">20</span>
                of <span id="count-total">{{ $total }}</span> records
            </p>
            <div class="flex items-center gap-2">
                <label class="text-xs font-semibold text-slate-400">Per page:</label>
                <select id="per-page-select"
                        class="text-xs font-bold border border-slate-200 rounded-lg px-2 py-1
                               focus:ring-1 focus:ring-[#006664] outline-none bg-white/80 cursor-pointer">
                    <option value="20" selected>20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left" style="min-width:1100px">
                <thead class="bg-slate-50/80">
                    <tr class="text-[.67rem] font-extrabold text-slate-500 uppercase tracking-wider">
                        <th class="px-4 py-3 text-center w-12">#</th>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Activity</th>
                        <th class="px-4 py-3 whitespace-nowrap">Check-in Time</th>
                        <th class="px-4 py-3 text-center">Form</th>
                        <th class="px-4 py-3 text-center">Eval</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center w-14">Del</th>
                    </tr>
                </thead>
                <tbody id="checkin-tbody">
                    @forelse($checkins as $ci)
                    <tr data-student-id="{{ strtolower($ci->student_id) }}"
                        data-name="{{ strtolower(optional($ci->student)->firstname_en . ' ' . optional($ci->student)->lastname_en) }}"
                        data-status="{{ $ci->status }}">

                        {{-- Row # (set by JS) --}}
                        <td class="px-4 py-3.5 text-center text-xs font-bold text-slate-400 row-num"></td>

                        {{-- Student --}}
                        <td class="px-4 py-3.5">
                            <p class="text-sm font-extrabold text-[#006664] leading-none student-id-cell">
                                {{ $ci->student_id }}
                            </p>
                            <p class="text-xs font-semibold text-slate-600 mt-0.5 student-name-cell">
                                {{ optional($ci->student)->firstname_en }}
                                {{ optional($ci->student)->lastname_en }}
                            </p>
                        </td>

                        {{-- Activity --}}
                        <td class="px-4 py-3.5 text-sm font-medium text-slate-700 max-w-[240px]">
                            <span class="line-clamp-2 leading-snug">
                                {{ optional($ci->otactivity)->name ?? '—' }}
                            </span>
                        </td>

                        {{-- Time --}}
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500
                                         bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-100">
                                <i class="far fa-clock text-slate-400"></i>
                                {{ $ci->checked_in_at ? \Carbon\Carbon::parse($ci->checked_in_at)->format('j M Y · H:i') : '—' }}
                            </span>
                        </td>

                        {{-- Form submitted --}}
                        <td class="px-4 py-3.5 text-center">
                            @if($ci->form_id)
                                <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 border border-emerald-100">
                                    <i class="fas fa-check text-xs"></i>
                                </span>
                            @else
                                <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-slate-50 text-slate-300 border border-slate-100">
                                    <i class="fas fa-minus text-xs"></i>
                                </span>
                            @endif
                        </td>

                        {{-- Evaluated --}}
                        <td class="px-4 py-3.5 text-center">
                            @if($ci->evaluation_id)
                                <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 border border-emerald-100">
                                    <i class="fas fa-check text-xs"></i>
                                </span>
                            @else
                                <span class="inline-flex w-7 h-7 items-center justify-center rounded-full bg-slate-50 text-slate-300 border border-slate-100">
                                    <i class="fas fa-minus text-xs"></i>
                                </span>
                            @endif
                        </td>

                        {{-- Status select --}}
                        <td class="px-4 py-3.5 text-center">
                            <form action="{{ route('admin.otcheckin.updateStatus', $ci->id) }}"
                                  method="POST" class="inline">
                                @csrf @method('PUT')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs font-bold rounded-xl px-3 py-1.5 border-0
                                               focus:ring-2 focus:ring-[#006664] cursor-pointer
                                               appearance-none outline-none transition-colors
                                               {{ $ci->status === 'approved' ? 'sel-approved'
                                                : ($ci->status === 'rejected' ? 'sel-rejected' : 'sel-pending') }}">
                                    <option value="pending"  {{ $ci->status==='pending' ?'selected':'' }}>⏳ Pending</option>
                                    <option value="approved" {{ $ci->status==='approved'?'selected':'' }}>✅ Approved</option>
                                    <option value="rejected" {{ $ci->status==='rejected'?'selected':'' }}>❌ Rejected</option>
                                </select>
                            </form>
                        </td>

                        {{-- Delete --}}
                        <td class="px-4 py-3.5 text-center">
                            <form action="{{ route('admin.otcheckin.delete', $ci->id) }}" method="POST"
                                  onsubmit="return confirm('Delete this check-in?')">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 flex items-center justify-center rounded-xl
                                               bg-red-50 text-red-400 border border-red-100
                                               hover:bg-red-600 hover:text-white hover:border-red-600 transition">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr id="empty-row">
                        <td colspan="8" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center text-slate-400">
                                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-folder-open text-2xl"></i>
                                </div>
                                <p class="font-semibold text-slate-600">No check-ins found</p>
                                <p class="text-xs mt-1">Try a different search or filter.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ── Pagination bar ── --}}
        <div class="px-5 py-4 border-t border-slate-100/80 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p id="pg-info" class="text-xs text-slate-400 font-semibold"></p>
            <div id="pg-buttons" class="flex flex-wrap items-center gap-1.5"></div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Scroll-reveal ── */
    const obs = new IntersectionObserver((entries) => {
        entries.forEach((e,i) => {
            if (e.isIntersecting) { setTimeout(() => e.target.classList.add('in'), i*60); obs.unobserve(e.target); }
        });
    }, { threshold:.06 });
    document.querySelectorAll('.sr').forEach(el => obs.observe(el));

    /* ── Wire server-search button ── */
    document.getElementById('server-search-btn').addEventListener('click', function(e){
        document.getElementById('server-search-val').value =
            document.getElementById('live-search').value.trim();
    });

    /* ── Pagination state ── */
    const allRows = Array.from(document.querySelectorAll('#checkin-tbody tr:not(#empty-row)'));
    let perPage   = 20;
    let curPage   = 1;
    let filtered  = allRows.slice(); // reference to visible rows

    const countFrom  = document.getElementById('count-from');
    const countTo    = document.getElementById('count-to');
    const countTotal = document.getElementById('count-total');
    const pgInfo     = document.getElementById('pg-info');
    const pgButtons  = document.getElementById('pg-buttons');

    function totalPages(){ return Math.max(1, Math.ceil(filtered.length / perPage)); }

    function render(){
        const tp    = totalPages();
        if (curPage > tp) curPage = tp;
        const start = (curPage - 1) * perPage;
        const end   = Math.min(start + perPage, filtered.length);

        /* hide all, show page slice */
        allRows.forEach(r => r.style.display = 'none');
        filtered.forEach((r, i) => {
            r.style.display = (i >= start && i < end) ? '' : 'none';
            if (i >= start && i < end) {
                const numCell = r.querySelector('.row-num');
                if (numCell) numCell.textContent = start + (i - start) + 1;
            }
        });

        /* counts */
        countFrom.textContent  = filtered.length ? start + 1 : 0;
        countTo.textContent    = end;
        countTotal.textContent = filtered.length;
        pgInfo.textContent     = `Page ${curPage} of ${tp}`;

        /* pagination buttons */
        pgButtons.innerHTML = '';

        /* Prev */
        const prev = mkBtn('‹ Prev', curPage === 1);
        prev.addEventListener('click', () => { if(curPage > 1){ curPage--; render(); } });
        pgButtons.appendChild(prev);

        /* page numbers — show max 7 with ellipsis */
        const pages = pageRange(curPage, tp);
        pages.forEach(p => {
            if (p === '…') {
                const el = document.createElement('span');
                el.className = 'pg-btn pg-disabled';
                el.textContent = '…';
                pgButtons.appendChild(el);
            } else {
                const btn = mkBtn(p, false, p === curPage);
                btn.addEventListener('click', () => { curPage = p; render(); });
                pgButtons.appendChild(btn);
            }
        });

        /* Next */
        const next = mkBtn('Next ›', curPage === tp);
        next.addEventListener('click', () => { if(curPage < tp){ curPage++; render(); } });
        pgButtons.appendChild(next);
    }

    function mkBtn(label, disabled, active){
        const b = document.createElement('button');
        b.className = 'pg-btn' + (disabled?' pg-disabled':'') + (active?' pg-active':'');
        b.textContent = label;
        if(disabled) b.disabled = true;
        return b;
    }

    function pageRange(cur, total){
        if (total <= 7) return Array.from({length:total}, (_,i)=>i+1);
        if (cur <= 4)   return [1,2,3,4,5,'…',total];
        if (cur >= total-3) return [1,'…',total-4,total-3,total-2,total-1,total];
        return [1,'…',cur-1,cur,cur+1,'…',total];
    }

    /* ── Live search (filters rows client-side) ── */
    document.getElementById('live-search').addEventListener('input', function(){
        const q = this.value.trim().toLowerCase();
        filtered = q
            ? allRows.filter(r =>
                r.dataset.studentId.includes(q) || r.dataset.name.includes(q))
            : allRows.slice();
        curPage = 1;
        render();
        highlightMatch(q);
    });

    function highlightMatch(q){
        allRows.forEach(r => {
            ['student-id-cell','student-name-cell'].forEach(cls => {
                const el = r.querySelector('.'+cls);
                if(!el) return;
                const orig = el.dataset.orig || el.textContent;
                el.dataset.orig = orig;
                if(!q){ el.innerHTML = orig; return; }
                const regex = new RegExp('('+q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')+')', 'gi');
                el.innerHTML = orig.replace(regex, '<mark class="hl">$1</mark>');
            });
        });
    }

    /* ── Per-page selector ── */
    document.getElementById('per-page-select').addEventListener('change', function(){
        perPage = parseInt(this.value);
        curPage = 1;
        render();
    });

    /* initial render */
    render();
});
</script>

@endsection