@extends('layouts.components')

@section('title',
    Auth::user() instanceof \App\Models\Executive
        ? Auth::user()->name . ' ' . Auth::user()->lastname . ' (Teacher)'
        : (Auth::user() ? Auth::user()->firstname_en . ' ' . Auth::user()->lastname_en : 'Dashboard')
)

@section('content')

<style>
/* ═══════════════════════════════════════════
   Glass surface — lets background photo show
═══════════════════════════════════════════ */
.glass {
    background: rgba(255,255,255,.82);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 1.25rem;
}
.glass-dark {
    background: rgba(255,255,255,.92);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.7);
    border-radius: 1.25rem;
}

/* ═══════════════════════════════════════════
   Profile card  (21st.dev "hero card" mesh gradient)
═══════════════════════════════════════════ */
.profile-card {
    background: linear-gradient(135deg,#006664 0%,#004d4b 55%,#003836 100%);
    border-radius: 1.25rem; position:relative; overflow:hidden;
}
.profile-card::before {
    content:''; position:absolute; inset:0; pointer-events:none;
    background:
        radial-gradient(ellipse 70% 60% at 0% 10%,  rgba(0,201,167,.28) 0%, transparent 55%),
        radial-gradient(ellipse 50% 55% at 100% 90%, rgba(0,150,136,.20) 0%, transparent 55%);
}
.profile-card::after {
    content:''; position:absolute; pointer-events:none;
    width:320px; height:320px; border-radius:50%;
    background:rgba(255,255,255,.035); right:-70px; top:-70px;
}

/* ═══════════════════════════════════════════
   Action shortcut cards  (21st.dev "feature card")
═══════════════════════════════════════════ */
.action-card {
    display:flex; flex-direction:column; align-items:center;
    justify-content:center; text-align:center;
    padding:1.1rem .75rem; text-decoration:none; color:#475569;
    transition:transform .22s, box-shadow .22s, border-color .22s;
}
.action-card:hover {
    transform:translateY(-3px);
    box-shadow:0 10px 30px rgba(0,102,100,.14);
    border-color:rgba(0,102,100,.4) !important;
    color:#006664;
}
.action-icon {
    width:46px; height:46px; border-radius:13px;
    background:linear-gradient(135deg,#e6f4f4,#cdeeed);
    display:flex; align-items:center; justify-content:center;
    margin-bottom:.55rem;
    transition:background .22s, box-shadow .22s;
}
.action-card:hover .action-icon {
    background:linear-gradient(135deg,#006664,#00a896);
    box-shadow:0 4px 14px rgba(0,102,100,.30);
}
.action-card:hover .action-icon i { color:#fff !important; }

/* ═══════════════════════════════════════════
   Badge pills  (21st.dev "status pill")
═══════════════════════════════════════════ */
.badge {
    display:inline-flex; align-items:center; gap:.3rem;
    padding:.25rem .8rem; border-radius:999px;
    font-size:.72rem; font-weight:700; letter-spacing:.02em; flex-shrink:0;
    white-space:nowrap;
}
.badge-pending  { background:#fefce8; color:#92400e; border:1px solid #fde68a; }
.badge-approved { background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; }
.badge-rejected { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }

.ping-wrap { position:relative; display:inline-flex; width:8px; height:8px; }
.ping-wrap .ring {
    animation:_ping 1.3s cubic-bezier(0,0,.2,1) infinite;
    position:absolute; inset:0; border-radius:50%; background:#f59e0b; opacity:.7;
}
.ping-wrap .dot { position:relative; width:8px; height:8px; border-radius:50%; background:#d97706; }
@keyframes _ping { 75%,100%{ transform:scale(2.2); opacity:0; } }

/* ═══════════════════════════════════════════
   Booking card  (21st.dev "list item" with left stripe)
═══════════════════════════════════════════ */
.booking-card { position:relative; transition:box-shadow .2s; }
.booking-card:hover { box-shadow:0 6px 22px rgba(0,0,0,.09); }
.bk-stripe {
    position:absolute; left:0; top:0; bottom:0;
    width:4px; border-radius:4px 0 0 4px;
}

/* ═══════════════════════════════════════════
   Activity row  (21st.dev timeline row style)
═══════════════════════════════════════════ */
.activity-row {
    display:flex; align-items:flex-start; gap:.875rem;
    padding:1rem 1.25rem; transition:background .18s; border-radius:.75rem;
}
.activity-row:hover { background:rgba(0,102,100,.04); }
.act-dot {
    width:10px; height:10px; border-radius:50%;
    margin-top:.4rem; flex-shrink:0; border:2.5px solid #fff;
}
.act-dot.approved { background:#22c55e; box-shadow:0 0 0 2px #dcfce7; }
.act-dot.pending  { background:#f59e0b; box-shadow:0 0 0 2px #fef3c7; }
.act-dot.rejected { background:#ef4444; box-shadow:0 0 0 2px #fee2e2; }

.chip {
    display:inline-flex; align-items:center; gap:.25rem;
    padding:.2rem .6rem; border-radius:.45rem;
    font-size:.68rem; font-weight:700;
    background:linear-gradient(135deg,#e6f4f4,#cdeeed); color:#006664;
}

/* ═══════════════════════════════════════════
   Section header bar
═══════════════════════════════════════════ */
.sec-bar {
    display:flex; align-items:center; justify-content:space-between;
    padding:1rem 1.25rem; border-bottom:1px solid rgba(0,0,0,.05);
}
.sec-icon {
    width:32px; height:32px; border-radius:9px; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
    background:linear-gradient(135deg,#006664,#00a896);
}

/* ═══════════════════════════════════════════
   Passport score mini-card  (stats tile)
═══════════════════════════════════════════ */
.score-tile {
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    gap:.3rem; padding:.9rem .5rem; border-radius:1rem;
    background:rgba(255,255,255,.75); border:1px solid rgba(255,255,255,.7);
    text-align:center; transition:transform .2s, box-shadow .2s;
    backdrop-filter:blur(8px);
}
.score-tile:hover { transform:translateY(-2px); box-shadow:0 6px 18px rgba(0,102,100,.12); }
.score-tile .st-num { font-size:1.5rem; font-weight:800; color:#006664; line-height:1; }
.score-tile .st-lbl { font-size:.62rem; font-weight:700; text-transform:uppercase;
                       letter-spacing:.06em; color:#64748b; line-height:1.2; }

/* ═══════════════════════════════════════════
   Teacher table
═══════════════════════════════════════════ */
.t-th {
    padding:.8rem 1.1rem; font-size:.68rem; font-weight:700;
    letter-spacing:.07em; text-transform:uppercase; color:#64748b;
    background:rgba(248,250,252,.85); border-bottom:1px solid #e2e8f0; white-space:nowrap;
}
.t-td {
    padding:.9rem 1.1rem; font-size:.875rem; color:#334155;
    border-bottom:1px solid #f1f5f9;
}
tbody tr:last-child .t-td { border-bottom:none; }
tbody tr:hover .t-td { background:rgba(0,102,100,.03); }

/* ═══════════════════════════════════════════
   Empty state
═══════════════════════════════════════════ */
.empty-box {
    display:flex; flex-direction:column; align-items:center;
    justify-content:center; padding:2.5rem 1rem; color:#94a3b8;
}
.empty-box .ei {
    width:52px; height:52px; border-radius:50%; background:#f1f5f9;
    display:flex; align-items:center; justify-content:center; margin-bottom:.875rem;
}

/* ═══════════════════════════════════════════
   Desktop 2-col layout helpers
═══════════════════════════════════════════ */
.dash-grid {
    display:grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
}
@media (min-width:1024px) {
    .dash-grid { grid-template-columns: minmax(0,1.65fr) minmax(0,1fr); }
    .col-span-full { grid-column: 1 / -1; }
}
</style>

@php
    $isStudent = Auth::user() instanceof \App\Models\Student;
    $isTeacher = Auth::user() instanceof \App\Models\Executive;

    $fullName = $isStudent
        ? trim(Auth::user()->prefix_en.' '.Auth::user()->firstname_en.' '.Auth::user()->lastname_en)
        : trim(Auth::user()->prefix.' '.Auth::user()->name.' '.Auth::user()->lastname);

    $program = $isStudent ? (Auth::user()->programname_en ?? null) : null;
    $faculty = $isStudent ? (Auth::user()->facultyname_en ?? 'SOLGEN') : 'SOLGEN';

    $nl = mb_strlen($fullName);
    $fsz = $nl > 45 ? 'text-xl sm:text-2xl lg:text-3xl'
         : ($nl > 28 ? 'text-2xl sm:text-3xl lg:text-4xl'
                     : 'text-3xl sm:text-4xl lg:text-5xl');
@endphp

{{-- ─── Page wrapper ─── --}}
<div class="container mx-auto px-4 sm:px-6 py-6 lg:py-10 max-w-7xl">

    {{-- ═══════════════════════════════════════════════
         ROW 1  Profile card + Quick actions  (full width)
    ═══════════════════════════════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">

        {{-- Profile card (takes 2 of 3 cols on desktop) --}}
        <div class="lg:col-span-2 profile-card shadow-xl">
            <div class="relative z-10 p-6 sm:p-8 flex flex-col sm:flex-row items-center gap-6">

                {{-- Avatar box --}}
                <div class="flex-shrink-0">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 lg:w-28 lg:h-28 rounded-2xl bg-white/10
                                border border-white/20 flex items-center justify-center shadow-inner">
                        <i class="fas fa-user text-4xl sm:text-5xl lg:text-6xl text-white/75"></i>
                    </div>
                </div>

                {{-- Name / role info --}}
                <div class="flex-1 min-w-0 text-center sm:text-left">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                                 bg-white/15 border border-white/20 text-white mb-3 tracking-wide">
                        @if(Auth::user()->is_admin == 1)
                            <i class="fas fa-shield-alt"></i> Administrator
                        @elseif($isTeacher)
                            <i class="fas fa-chalkboard-teacher"></i> Teacher
                        @else
                            <i class="fas fa-id-card"></i> {{ Auth::user()->studentcode }}
                        @endif
                    </span>
                    <h2 class="{{ $fsz }} font-extrabold text-white leading-tight break-words mb-2">
                        {{ $fullName }}
                    </h2>
                    <p class="text-teal-200 text-sm font-semibold flex flex-wrap items-center gap-x-2 gap-y-0.5
                               justify-center sm:justify-start">
                        <span><i class="fas fa-university text-teal-300/80 mr-1"></i>{{ $faculty }}</span>
                        @if($program)
                            <span class="text-white/25">·</span>
                            <span class="text-teal-100/65 font-normal text-xs">{{ $program }}</span>
                        @endif
                    </p>
                </div>

                {{-- Mini stats (student only) —
                     stacked vertically on desktop, row on mobile --}}
                @if($isStudent)
                <div class="flex sm:flex-row lg:flex-col gap-3 flex-shrink-0">
                    @php
                        $totalAct  = $checkins->count();
                        $totalAppr = $checkins->where('status','approved')->count();
                        $totalPts  = $checkins->where('status','approved')->sum(function($c){
                            return ($c->activity->gratitude_points  ?? 0)
                                 + ($c->activity->discipline_points ?? 0)
                                 + ($c->activity->volunteer_points  ?? 0)
                                 + ($c->activity->leadership_points ?? 0)
                                 + ($c->activity->patriotism_points ?? 0);
                        });
                    @endphp
                    <div class="text-center bg-white/12 border border-white/18 rounded-xl px-5 py-3 min-w-[76px]">
                        <p class="text-2xl lg:text-3xl font-extrabold text-white leading-none">{{ $totalAct }}</p>
                        <p class="text-[.63rem] text-teal-200 font-semibold mt-1 uppercase tracking-wide">Activities</p>
                    </div>
                    <div class="text-center bg-white/12 border border-white/18 rounded-xl px-5 py-3 min-w-[76px]">
                        <p class="text-2xl lg:text-3xl font-extrabold text-white leading-none">{{ $totalAppr }}</p>
                        <p class="text-[.63rem] text-teal-200 font-semibold mt-1 uppercase tracking-wide">Approved</p>
                    </div>
                    <div class="text-center bg-white/12 border border-white/18 rounded-xl px-5 py-3 min-w-[76px]">
                        <p class="text-2xl lg:text-3xl font-extrabold text-white leading-none">{{ $totalPts }}</p>
                        <p class="text-[.63rem] text-teal-200 font-semibold mt-1 uppercase tracking-wide">Total pts</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Quick action cards — 2×2 in right column --}}
        <div class="grid grid-cols-2 gap-3">
            @php
            $actions = [
                ['href'=>'/checkin',       'icon'=>'fas fa-map-marker-alt', 'label'=>'Check-in',    'sub'=>'Log attendance'],
                ['href'=>'/certificate',   'icon'=>'fas fa-award',           'label'=>'Certificate', 'sub'=>'Download yours'],
                ['href'=>'/booking',       'icon'=>'far fa-calendar-check',  'label'=>'Booking',     'sub'=>'Reserve a room'],
                ['href'=>'https://abroad.wu.ac.th/extra-curricular/',
                                           'icon'=>'fas fa-clipboard-list',  'label'=>'Schedule',    'sub'=>'View activities', 'target'=>'_blank'],
            ];
            @endphp
            @foreach($actions as $a)
            <a href="{{ $a['href'] }}" @isset($a['target']) target="{{ $a['target'] }}" @endisset
               class="action-card glass">
                <div class="action-icon">
                    <i class="{{ $a['icon'] }} text-lg text-[#006664]"></i>
                </div>
                <span class="text-sm font-bold leading-tight">{{ $a['label'] }}</span>
                <span class="text-[.65rem] text-slate-400 mt-0.5 hidden sm:block">{{ $a['sub'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         STUDENT VIEW
    ═══════════════════════════════════════════════ --}}
    @if($isStudent)

    {{-- ─ Desktop: 2-col grid  (activities left, booking+scores right) ─ --}}
    <div class="dash-grid">

        {{-- LEFT col: Recent activities --}}
        <div class="glass-dark shadow-sm overflow-hidden">
            <div class="sec-bar">
                <div class="flex items-center gap-2.5">
                    <div class="sec-icon"><i class="fas fa-history text-white text-xs"></i></div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Recent Activities</p>
                        <p class="text-xs text-slate-400">Latest {{ $checkins->count() }} check-in record{{ $checkins->count() != 1 ? 's' : '' }}</p>
                    </div>
                </div>
                <a href="/checkin"
                   class="text-xs font-bold text-[#006664] hover:underline underline-offset-2 flex-shrink-0 flex items-center gap-1">
                    View all <i class="fas fa-chevron-right text-[.6rem]"></i>
                </a>
            </div>

            @forelse($checkins as $ci)
            @php
                $pts = collect([
                    'Gratitude'  => $ci->activity->gratitude_points,
                    'Discipline' => $ci->activity->discipline_points,
                    'Volunteer'  => $ci->activity->volunteer_points,
                    'Leadership' => $ci->activity->leadership_points,
                    'Patriotism' => $ci->activity->patriotism_points,
                ])->filter();
                $rowTotal = $pts->sum();
            @endphp
            <div class="activity-row {{ !$loop->last ? 'border-b border-slate-100/80' : '' }}">
                <div class="act-dot {{ $ci->status }} flex-shrink-0"></div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2 flex-wrap">
                        <p class="text-sm font-bold text-slate-800 leading-snug flex-1 min-w-0">
                            {{ $ci->activity->name }}
                        </p>
                        @if($ci->status === 'approved')
                            <span class="badge badge-approved">
                                <i class="fas fa-check-circle text-emerald-500 text-[.65rem]"></i> Approved
                            </span>
                        @elseif($ci->status === 'pending')
                            <span class="badge badge-pending">
                                <span class="ping-wrap"><span class="ring"></span><span class="dot"></span></span> Pending
                            </span>
                        @else
                            <span class="badge badge-rejected">
                                <i class="fas fa-times-circle text-[.65rem]"></i> Rejected
                            </span>
                        @endif
                    </div>

                    @if($ci->checked_in_at)
                    <p class="text-xs text-slate-400 mt-0.5 flex items-center gap-1.5">
                        <i class="far fa-clock text-slate-300"></i>
                        {{ \Carbon\Carbon::parse($ci->checked_in_at)->format('j M Y · H:i') }}
                    </p>
                    @endif

                    {{-- Score chips + row total --}}
                    @if($pts->count())
                    <div class="flex flex-wrap items-center gap-1 mt-1.5">
                        @foreach($pts as $lbl => $val)
                        <span class="chip">
                            <i class="fas fa-star text-[.5rem]"></i>
                            {{ substr($lbl,0,1) }} {{ $val }}
                        </span>
                        @endforeach
                        <span class="ml-auto text-xs font-extrabold text-[#006664]">
                            +{{ $rowTotal }} pts
                        </span>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="empty-box">
                <div class="ei"><i class="fas fa-map-marker-alt text-xl text-slate-400"></i></div>
                <p class="text-sm font-semibold text-slate-600">No activities yet.</p>
                <p class="text-xs text-slate-400 mt-1">
                    <a href="/checkin" class="text-[#006664] font-bold underline underline-offset-2">Check-in</a>
                    to get started.
                </p>
            </div>
            @endforelse
        </div>

        {{-- RIGHT col: Passport score tiles + Booking --}}
        <div class="flex flex-col gap-4">

            {{-- Passport score mini-tiles  (21st.dev "stats grid") --}}
            <div class="glass-dark shadow-sm overflow-hidden">
                <div class="sec-bar">
                    <div class="flex items-center gap-2.5">
                        <div class="sec-icon"><i class="fas fa-passport text-white text-xs"></i></div>
                        <div>
                            <p class="text-sm font-extrabold text-slate-800">Passport Scores</p>
                            <p class="text-xs text-slate-400">Approved activities only</p>
                        </div>
                    </div>
                </div>
                @php
                    $scoreMap = [
                        ['key'=>'gratitude_points',  'label'=>'Gratitude',   'icon'=>'fas fa-heart',         'color'=>'text-rose-500',   'bg'=>'bg-rose-50'],
                        ['key'=>'discipline_points', 'label'=>'Discipline',  'icon'=>'fas fa-bolt',           'color'=>'text-amber-500',  'bg'=>'bg-amber-50'],
                        ['key'=>'volunteer_points',  'label'=>'Volunteer',   'icon'=>'fas fa-hands-helping',  'color'=>'text-sky-500',    'bg'=>'bg-sky-50'],
                        ['key'=>'leadership_points', 'label'=>'Leadership',  'icon'=>'fas fa-crown',          'color'=>'text-purple-500', 'bg'=>'bg-purple-50'],
                        ['key'=>'patriotism_points', 'label'=>'Patriotism',  'icon'=>'fas fa-flag',           'color'=>'text-emerald-500','bg'=>'bg-emerald-50'],
                    ];
                    $approvedCheckins = $checkins->where('status','approved');
                @endphp
                <div class="grid grid-cols-5 gap-0 divide-x divide-slate-100/80">
                    @foreach($scoreMap as $sc)
                    @php $sum = $approvedCheckins->sum(fn($c) => $c->activity->{$sc['key']} ?? 0); @endphp
                    <div class="score-tile rounded-none border-0 border-b border-slate-50 py-4">
                        <div class="w-7 h-7 rounded-lg {{ $sc['bg'] }} flex items-center justify-center mb-1">
                            <i class="{{ $sc['icon'] }} text-xs {{ $sc['color'] }}"></i>
                        </div>
                        <p class="st-num text-xl">{{ $sum }}</p>
                        <p class="st-lbl text-[.58rem] leading-tight px-0.5">{{ $sc['label'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Room bookings  (21st.dev "notification list") --}}
            <div class="glass-dark shadow-sm overflow-hidden">
                <div class="sec-bar">
                    <div class="flex items-center gap-2.5">
                        <div class="sec-icon"><i class="far fa-calendar-check text-white text-xs"></i></div>
                        <div>
                            <p class="text-sm font-extrabold text-slate-800">Room Bookings</p>
                            <p class="text-xs text-slate-400">Your latest requests</p>
                        </div>
                    </div>
                    <a href="/booking"
                       class="text-xs font-bold text-[#006664] hover:underline underline-offset-2 flex-shrink-0 flex items-center gap-1">
                        All <i class="fas fa-chevron-right text-[.6rem]"></i>
                    </a>
                </div>

                @forelse($bookings as $bk)
                @php
                    $stripe = $bk->status == 1 ? 'bg-emerald-500' : ($bk->status == 0 ? 'bg-amber-400' : 'bg-red-400');
                @endphp
                <div class="booking-card {{ !$loop->last ? 'border-b border-slate-100/60' : '' }}">
                    <div class="bk-stripe {{ $stripe }}"></div>
                    <div class="flex items-center justify-between gap-3 pl-5 pr-4 py-3.5">
                        <div class="min-w-0 flex-1">
                            <p class="text-[.68rem] font-bold text-slate-400 uppercase tracking-wide mb-0.5 truncate">
                                {{ $bk->room->teacher_name ?? '—' }}
                            </p>
                            <p class="text-sm font-extrabold text-slate-800 truncate">
                                {{ $bk->room->name ?? 'Room' }}
                            </p>
                            <p class="text-xs text-slate-400 mt-0.5 flex items-center gap-1.5 flex-wrap">
                                <i class="far fa-calendar-alt text-slate-300"></i>
                                {{ \Carbon\Carbon::parse($bk->date)->format('j M Y') }}
                                @if($bk->room->time_slot ?? false)
                                    <span class="text-slate-300">·</span>
                                    <span>{{ $bk->room->time_slot }}</span>
                                @endif
                            </p>
                        </div>
                        @if($bk->status == 0)
                            <span class="badge badge-pending">
                                <span class="ping-wrap"><span class="ring"></span><span class="dot"></span></span> Pending
                            </span>
                        @elseif($bk->status == 1)
                            <span class="badge badge-approved">
                                <i class="fas fa-check-circle text-emerald-500 text-[.65rem]"></i> Approved
                            </span>
                        @else
                            <span class="badge badge-rejected">
                                <i class="fas fa-times-circle text-red-500 text-[.65rem]"></i> Ignored
                            </span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="empty-box py-8">
                    <div class="ei"><i class="fas fa-door-open text-xl text-slate-400"></i></div>
                    <p class="text-sm font-semibold text-slate-600">No bookings yet.</p>
                    <p class="text-xs text-slate-400 mt-1">
                        <a href="/booking" class="text-[#006664] font-bold underline underline-offset-2">Book a room</a>
                    </p>
                </div>
                @endforelse
            </div>

        </div>{{-- end right col --}}
    </div>{{-- end dash-grid --}}

    {{-- ═══════════════════════════════════════════════
         TEACHER VIEW
    ═══════════════════════════════════════════════ --}}
    @elseif($isTeacher)

    <div class="glass-dark shadow-sm overflow-hidden">
        <div class="sec-bar">
            <div class="flex items-center gap-2.5">
                <div class="sec-icon"><i class="far fa-calendar-check text-white text-xs"></i></div>
                <div>
                    <p class="text-sm font-extrabold text-slate-800">My Bookings</p>
                    <p class="text-xs text-slate-400">Latest student appointment requests</p>
                </div>
            </div>
            <a href="/booking"
               class="text-xs font-bold text-[#006664] hover:underline underline-offset-2 flex-shrink-0 flex items-center gap-1">
                Manage all <i class="fas fa-chevron-right text-[.6rem]"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="t-th text-left">Student ID</th>
                        <th class="t-th text-left">Full Name</th>
                        <th class="t-th text-left">Date</th>
                        <th class="t-th text-left hidden lg:table-cell">Notes</th>
                        <th class="t-th text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teacher_bookings as $tb)
                    <tr>
                        <td class="t-td font-mono font-semibold text-slate-700 text-xs">{{ $tb->student_id }}</td>
                        <td class="t-td font-semibold">{{ $tb->full_name }}</td>
                        <td class="t-td text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($tb->date)->format('j M Y') }}</td>
                        <td class="t-td text-slate-400 text-xs hidden lg:table-cell">
                            <span class="truncate block max-w-[200px]">{{ $tb->additional_requests ?: '—' }}</span>
                        </td>
                        <td class="t-td text-center">
                            @if($tb->status == 0)
                                <a href="/booking" class="badge badge-pending">
                                    <span class="ping-wrap"><span class="ring"></span><span class="dot"></span></span> Pending
                                </a>
                            @elseif($tb->status == 1)
                                <a href="/booking" class="badge badge-approved">
                                    <i class="fas fa-check-circle text-emerald-500 text-[.65rem]"></i> Approved
                                </a>
                            @else
                                <a href="/booking" class="badge badge-rejected">
                                    <i class="fas fa-times-circle text-[.65rem]"></i> Cancelled
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-box">
                                <div class="ei"><i class="fas fa-folder-open text-xl text-slate-400"></i></div>
                                <p class="text-sm font-semibold text-slate-600">No bookings yet.</p>
                                <p class="text-xs text-slate-400 mt-1">Student requests will appear here.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @endif

</div>

@endsection
