@extends('layouts.components')
@section('title', 'Dashboard')

@section('content')
<style>
/* ═══════════════════════════════════════════
   Glass surface
═══════════════════════════════════════════ */
.glass {
    background: rgba(255,255,255,.82);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.65);
    border-radius: 1.25rem;
}
.glass-solid {
    background: rgba(255,255,255,.95);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255,255,255,.7);
    border-radius: 1.25rem;
}

/* ═══════════════════════════════════════════
   Scroll-reveal
═══════════════════════════════════════════ */
.sr { opacity:0; transform:translateY(18px); transition:opacity .48s ease, transform .48s ease; }
.sr.in { opacity:1; transform:none; }

/* ═══════════════════════════════════════════
   Stat cards  (21st.dev Stats & KPIs)
═══════════════════════════════════════════ */
.stat-card {
    position: relative; overflow: hidden;
    transition: transform .22s ease, box-shadow .22s ease;
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 32px rgba(0,102,100,.12); }
/* shimmer on hover */
.stat-card::before {
    content:''; position:absolute; inset:0; border-radius:inherit;
    background: linear-gradient(135deg, rgba(0,102,100,.04), rgba(0,166,150,.04));
    opacity:0; transition:opacity .22s;
}
.stat-card:hover::before { opacity:1; }
/* decorative blob */
.stat-card::after {
    content:''; position:absolute; pointer-events:none;
    width:100px; height:100px; border-radius:50%;
    background: radial-gradient(circle, rgba(0,166,150,.08), transparent 70%);
    right:-18px; bottom:-18px;
}
.stat-number {
    font-size: 2.25rem; font-weight: 800;
    color: #0f172a; line-height: 1;
}
.stat-label {
    font-size: .68rem; font-weight: 700;
    letter-spacing: .09em; text-transform: uppercase; color: #94a3b8;
    margin-top: .2rem;
}
.stat-delta {
    font-size: .72rem; font-weight: 700;
    display: inline-flex; align-items: center; gap: .25rem;
    padding: .2rem .6rem; border-radius: 999px; margin-top: .6rem;
}

/* ═══════════════════════════════════════════
   Progress bar (animated)
═══════════════════════════════════════════ */
.prog-track {
    height: 5px; border-radius: 999px;
    background: #f1f5f9; overflow: hidden; margin-top: .8rem;
}
.prog-fill {
    height: 100%; border-radius: 999px; width: 0;
    background: linear-gradient(90deg, #006664, #00c9a7);
    transition: width 1.3s cubic-bezier(.4,0,.2,1);
}

/* ═══════════════════════════════════════════
   Section header
═══════════════════════════════════════════ */
.sec-bar {
    display:flex; align-items:center; justify-content:space-between;
    padding: 1.1rem 1.4rem; border-bottom: 1px solid rgba(0,0,0,.05);
}
.sec-icon {
    width:34px; height:34px; border-radius:10px; flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
    background: linear-gradient(135deg,#006664,#00a896);
}

/* ═══════════════════════════════════════════
   Faculty bar rows  (21st.dev "list metric")
═══════════════════════════════════════════ */
.fac-bar-track {
    flex:1; height:6px; border-radius:999px;
    background:#f1f5f9; overflow:hidden;
}
.fac-bar-fill {
    height:100%; border-radius:999px; width:0;
    transition: width 1.1s cubic-bezier(.4,0,.2,1);
}

/* ═══════════════════════════════════════════
   Activity feed dot-line (21st.dev timeline)
═══════════════════════════════════════════ */
.feed-line {
    position:relative; padding-left:2rem;
}
.feed-line::before {
    content:''; position:absolute; left:.6rem; top:0; bottom:0;
    width:2px;
    background: linear-gradient(180deg,#cdeeed 0%,rgba(204,238,237,0) 100%);
    border-radius:2px;
}
.feed-dot {
    position:absolute; left:.35rem; top:.65rem;
    width:10px; height:10px; border-radius:50%;
    border:2.5px solid #fff;
}
.feed-dot.approved { background:#22c55e; box-shadow:0 0 0 2.5px #dcfce7; }
.feed-dot.pending  { background:#f59e0b; box-shadow:0 0 0 2.5px #fef3c7; }
.feed-dot.rejected { background:#ef4444; box-shadow:0 0 0 2.5px #fee2e2; }

/* ═══════════════════════════════════════════
   Badge
═══════════════════════════════════════════ */
.badge {
    display:inline-flex; align-items:center; gap:.3rem;
    padding:.22rem .75rem; border-radius:999px;
    font-size:.7rem; font-weight:700; letter-spacing:.02em;
}
.badge-approved { background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; }
.badge-pending  { background:#fefce8; color:#92400e; border:1px solid #fde68a; }
.badge-rejected { background:#fef2f2; color:#991b1b; border:1px solid #fecaca; }
</style>

@php
    $totalParticipants = $checkins->count();
    $totalApproved     = $checkins->where('status','approved')->count();
    $totalCerts        = $certificates->count();
    $totalFaculties    = $checkins->pluck('student.facultyname_en')->filter()->unique()->count();
    $totalActivities   = $checkins->pluck('activity.name')->filter()->unique()->count();
    $totalEvals        = $evaluates->count();
    $approvalRate      = $totalParticipants > 0 ? round($totalApproved / $totalParticipants * 100) : 0;
    $certRate          = $totalApproved  > 0 ? round($totalCerts / $totalApproved * 100) : 0;

    // Top 6 faculties by count
    $topFaculties = $checkins
        ->groupBy(fn($c) => $c->student->facultyname_en ?? 'Unknown')
        ->map(fn($g, $k) => ['name'=>$k,'count'=>$g->count()])
        ->sortByDesc('count')->take(6)->values();
    $maxFacCount = $topFaculties->max('count') ?: 1;

    // Recent 6 checkins
    $recentCheckins = $checkins->sortByDesc('checked_in_at')->take(6)->values();

    // Activity completion (checkins per activity, top 5)
    $topActivities = $checkins
        ->groupBy(fn($c) => $c->activity->name ?? 'Unknown')
        ->map(fn($g,$k) => ['name'=>$k,'count'=>$g->count(),'approved'=>$g->where('status','approved')->count()])
        ->sortByDesc('count')->take(5)->values();
    $maxActCount = $topActivities->max('count') ?: 1;
@endphp

<div class="container mx-auto px-4 sm:px-6 py-7 max-w-7xl">

    {{-- ═══════════════════ HEADER ════════════════════ --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7 sr" style="transition-delay:.03s">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#006664] to-[#00a896] flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-chart-pie text-white text-sm"></i>
                </span>
                Dashboard
            </h1>
            <p class="text-sm text-slate-400 mt-0.5 ml-10">Overview of system activities &amp; statistics</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            {{-- Activity filter --}}
            <form action="{{ route('filter.dashboard') }}" method="GET">
                <div class="relative">
                    <i class="fas fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    <select name="activity" onchange="this.form.submit()"
                            class="pl-8 pr-8 py-2 text-sm font-medium border border-slate-200 rounded-xl bg-white/80
                                   focus:ring-2 focus:ring-[#006664] focus:border-[#006664] outline-none appearance-none
                                   text-slate-700 cursor-pointer backdrop-blur"
                            style="min-width:200px">
                        <option value="" {{ request('activity') ? '' : 'selected' }}>All Activities</option>
                        @foreach($activities as $act)
                        <option value="{{ $act->name }}" {{ request('activity') == $act->name ? 'selected' : '' }}>
                            {{ \Illuminate\Support\Str::limit($act->name, 38) }}
                        </option>
                        @endforeach
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-[.6rem] pointer-events-none"></i>
                </div>
            </form>

            {{-- Export --}}
            <form action="{{ route('download.dashboard') }}" method="GET">
                <button type="submit"
                        class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-white rounded-xl
                               bg-gradient-to-r from-[#006664] to-[#00a896]
                               hover:opacity-90 transition shadow-sm shadow-teal-900/20">
                    <i class="fas fa-download text-xs"></i> Export CSV
                </button>
            </form>
        </div>
    </div>

    {{-- ═══════════════════ STAT CARDS (21st.dev KPI tiles) ════════════════════ --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        @php
        $statCards = [
            ['value' => number_format($totalParticipants), 'label'=>'Participants',   'icon'=>'fas fa-users',        'color'=>'bg-sky-50 text-sky-600',    'prog'=> min(100,$totalParticipants/10)],
            ['value' => number_format($totalActivities),   'label'=>'Activities',     'icon'=>'fas fa-calendar-check','color'=>'bg-amber-50 text-amber-500', 'prog'=> min(100,$totalActivities*10)],
            ['value' => number_format($totalCerts),        'label'=>'Certificates',   'icon'=>'fas fa-award',         'color'=>'bg-emerald-50 text-emerald-600','prog'=> $certRate],
            ['value' => number_format($totalFaculties),    'label'=>'Faculties',      'icon'=>'fas fa-university',    'color'=>'bg-purple-50 text-purple-600','prog'=> min(100,$totalFaculties*8)],
        ];
        @endphp

        @foreach($statCards as $i => $s)
        <div class="glass stat-card p-5 sr" style="transition-delay:{{ 0.06 + $i*0.06 }}s">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="stat-label">{{ $s['label'] }}</p>
                    <p class="stat-number mt-1">{{ $s['value'] }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl {{ $s['color'] }} flex items-center justify-center flex-shrink-0">
                    <i class="{{ $s['icon'] }} text-lg"></i>
                </div>
            </div>
            <div class="prog-track">
                <div class="prog-fill" data-w="{{ (int)$s['prog'] }}"></div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Secondary stat row --}}
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="glass stat-card p-5 sr" style="transition-delay:.3s">
            <p class="stat-label">Approval Rate</p>
            <div class="flex items-end gap-2 mt-1">
                <p class="stat-number">{{ $approvalRate }}<span class="text-lg text-slate-400">%</span></p>
            </div>
            <div class="prog-track">
                <div class="prog-fill" data-w="{{ $approvalRate }}"></div>
            </div>
        </div>
        <div class="glass stat-card p-5 sr" style="transition-delay:.36s">
            <p class="stat-label">Cert Rate</p>
            <div class="flex items-end gap-2 mt-1">
                <p class="stat-number">{{ $certRate }}<span class="text-lg text-slate-400">%</span></p>
            </div>
            <div class="prog-track">
                <div class="prog-fill" data-w="{{ $certRate }}"></div>
            </div>
        </div>
        <div class="glass stat-card p-5 sr" style="transition-delay:.42s">
            <p class="stat-label">Evaluations</p>
            <p class="stat-number mt-1">{{ number_format($totalEvals) }}</p>
            <div class="prog-track">
                <div class="prog-fill" data-w="{{ min(100, $totalEvals * 5) }}"></div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════ CHARTS ROW ════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-5 mb-6">

        {{-- Bar chart (wider) --}}
        <div class="lg:col-span-3 glass-solid shadow-sm overflow-hidden sr" style="transition-delay:.18s">
            <div class="sec-bar">
                <div class="flex items-center gap-2.5">
                    <div class="sec-icon"><i class="fas fa-chart-bar text-white text-xs"></i></div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Participants by Faculty</p>
                        <p class="text-xs text-slate-400">Check-in distribution across faculties</p>
                    </div>
                </div>
            </div>
            <div class="p-5">
                <div class="relative" style="height:260px">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Doughnut chart (narrower) --}}
        <div class="lg:col-span-2 glass-solid shadow-sm overflow-hidden sr" style="transition-delay:.24s">
            <div class="sec-bar">
                <div class="flex items-center gap-2.5">
                    <div class="sec-icon"><i class="fas fa-chart-pie text-white text-xs"></i></div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Progression Stages</p>
                        <p class="text-xs text-slate-400">Check-in → Form → Evaluation</p>
                    </div>
                </div>
            </div>
            <div class="p-5 flex flex-col items-center">
                <div class="relative" style="height:200px;width:200px">
                    <canvas id="doughnutChart"></canvas>
                    {{-- Centre label --}}
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <p class="text-2xl font-extrabold text-slate-800">{{ $totalParticipants }}</p>
                        <p class="text-[.65rem] font-bold text-slate-400 uppercase tracking-wide">Total</p>
                    </div>
                </div>
                <div class="flex flex-wrap justify-center gap-3 mt-4">
                    @foreach([['#0ea5e9','Check-in'],['#f59e0b','Form'],['#10b981','Evaluated']] as [$c,$l])
                    <span class="flex items-center gap-1.5 text-xs font-semibold text-slate-600">
                        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:{{ $c }}"></span>
                        {{ $l }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════ BOTTOM ROW ════════════════════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        {{-- Faculty breakdown  (21st.dev "list metric" rows) --}}
        <div class="glass-solid shadow-sm overflow-hidden sr" style="transition-delay:.3s">
            <div class="sec-bar">
                <div class="flex items-center gap-2.5">
                    <div class="sec-icon"><i class="fas fa-university text-white text-xs"></i></div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Top Faculties</p>
                        <p class="text-xs text-slate-400">Ranked by participant count</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full">
                    Top {{ $topFaculties->count() }}
                </span>
            </div>
            <div class="divide-y divide-slate-100/80">
                @forelse($topFaculties as $i => $fac)
                @php
                    $pct = round($fac['count'] / $maxFacCount * 100);
                    $barColors = ['#006664','#0ea5e9','#f59e0b','#10b981','#8b5cf6','#f43f5e'];
                    $bc = $barColors[$i % count($barColors)];
                @endphp
                <div class="px-5 py-3.5 hover:bg-teal-50/30 transition-colors">
                    <div class="flex items-center justify-between gap-3 mb-1.5">
                        <p class="text-sm font-semibold text-slate-700 truncate flex-1 min-w-0">
                            {{ $fac['name'] ?: 'Unknown' }}
                        </p>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <span class="text-sm font-extrabold text-slate-800">{{ $fac['count'] }}</span>
                            <span class="text-xs text-slate-400">{{ round($fac['count'] / max($totalParticipants,1) * 100) }}%</span>
                        </div>
                    </div>
                    <div class="fac-bar-track">
                        <div class="fac-bar-fill" data-w="{{ $pct }}" style="background:{{ $bc }}"></div>
                    </div>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-slate-400 text-sm">No data.</div>
                @endforelse
            </div>
        </div>

        {{-- Recent check-ins  (21st.dev timeline feed) --}}
        <div class="glass-solid shadow-sm overflow-hidden sr" style="transition-delay:.36s">
            <div class="sec-bar">
                <div class="flex items-center gap-2.5">
                    <div class="sec-icon"><i class="fas fa-history text-white text-xs"></i></div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Recent Check-ins</p>
                        <p class="text-xs text-slate-400">Latest 6 participant entries</p>
                    </div>
                </div>
                <a href="{{ route('admin.checkin') }}"
                   class="text-xs font-bold text-[#006664] hover:underline underline-offset-2 flex-shrink-0 flex items-center gap-1">
                    View all <i class="fas fa-chevron-right text-[.6rem]"></i>
                </a>
            </div>
            <div class="p-5">
                <div class="feed-line space-y-4">
                    @forelse($recentCheckins as $ci)
                    <div class="relative">
                        <div class="feed-dot {{ $ci->status }}"></div>
                        <div class="flex items-start justify-between gap-3 ml-1">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-slate-800 leading-snug truncate">
                                    {{ optional($ci->student)->firstname_en }}
                                    {{ optional($ci->student)->lastname_en }}
                                </p>
                                <p class="text-xs text-slate-400 mt-0.5 truncate">
                                    {{ \Illuminate\Support\Str::limit(optional($ci->activity)->name, 38) }}
                                </p>
                                @if($ci->checked_in_at)
                                <p class="text-[.65rem] text-slate-300 mt-0.5">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ \Carbon\Carbon::parse($ci->checked_in_at)->format('j M Y · H:i') }}
                                </p>
                                @endif
                            </div>
                            @if($ci->status === 'approved')
                                <span class="badge badge-approved flex-shrink-0 text-[.68rem]">
                                    <i class="fas fa-check-circle text-emerald-500 text-[.6rem]"></i> Approved
                                </span>
                            @elseif($ci->status === 'pending')
                                <span class="badge badge-pending flex-shrink-0 text-[.68rem]">Pending</span>
                            @else
                                <span class="badge badge-rejected flex-shrink-0 text-[.68rem]">Rejected</span>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400 text-center py-6">No check-in records.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Scroll-reveal ── */
    const obs = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('in'), i * 55);
                obs.unobserve(e.target);
            }
        });
    }, { threshold: 0.06 });
    document.querySelectorAll('.sr').forEach(el => obs.observe(el));

    /* ── Animated progress bars ── */
    const barObs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.querySelectorAll('.prog-fill, .fac-bar-fill').forEach(f => {
                    setTimeout(() => f.style.width = (f.dataset.w || 0) + '%', 300);
                });
                barObs.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });
    document.querySelectorAll('.stat-card, .glass-solid').forEach(el => barObs.observe(el));

    /* ── Chart defaults ── */
    Chart.defaults.font.family = "'LINESeedSansTH_W_Rg', 'K2D', sans-serif";
    Chart.defaults.color = '#64748b';

    const COLORS = ['#006664','#0ea5e9','#f59e0b','#10b981','#8b5cf6','#f43f5e','#14b8a6','#f97316'];

    /* ── Bar chart: Participants by Faculty ── */
    const facLabels = {!! $checkins->groupBy(fn($c) => optional($c->student)->facultyname_en ?? 'Unknown')
        ->map(fn($g, $k) => $k)->values()->toJson() !!};
    const facData   = {!! $checkins->groupBy(fn($c) => optional($c->student)->facultyname_en ?? 'Unknown')
        ->map(fn($g) => $g->count())->values()->toJson() !!};

    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: facLabels,
            datasets: [{
                label: 'Participants',
                data: facData,
                backgroundColor: COLORS,
                borderRadius: 8,
                borderSkipped: false,
                barPercentage: 0.55,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15,23,42,.92)',
                    padding: 12,
                    cornerRadius: 10,
                    titleFont: { weight: 'bold', size: 13 },
                    bodyFont: { size: 13 },
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: { color: '#94a3b8', precision: 0 },
                    border: { display: false }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#94a3b8',
                        maxRotation: 35,
                        callback: function(v) {
                            const l = this.getLabelForValue(v) || '';
                            return l.length > 14 ? l.substr(0, 14) + '…' : l;
                        }
                    },
                    border: { display: false }
                }
            }
        }
    });

    /* ── Doughnut: progression stages ── */
    const checkinTotal = {{ $checkins->whereNotNull('checked_in_at')->count() }};
    const formTotal    = {{ $checkins->whereNotNull('form_id')->count() }};
    const evalTotal    = {{ $evaluates->count() }};

    new Chart(document.getElementById('doughnutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Check-in', 'Form', 'Evaluated'],
            datasets: [{
                data: [checkinTotal, formTotal, evalTotal],
                backgroundColor: ['#0ea5e9','#f59e0b','#10b981'],
                borderWidth: 3,
                borderColor: '#ffffff',
                hoverOffset: 6,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15,23,42,.92)',
                    padding: 12,
                    cornerRadius: 10,
                }
            }
        }
    });

});
</script>
@endsection
