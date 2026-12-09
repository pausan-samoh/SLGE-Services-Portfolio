@extends('layouts.components')
@section('title', 'Evaluate Activity')

@section('content')
<style>
/* ── Glass card ── */
.glass {
    background: rgba(255,255,255,.88);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255,255,255,.7);
}

/* ── Scroll-reveal ── */
.sr { opacity:0; transform:translateY(16px); transition:opacity .48s ease, transform .48s ease; }
.sr.in { opacity:1; transform:none; }

/* ════════════════════════════════════════
   STAR RATING  (21st.dev interactive stars)
   — CSS-only, right-to-left hover trick
════════════════════════════════════════ */
.star-group {
    display: inline-flex;
    flex-direction: row-reverse;          /* reverse so CSS sibling works */
    gap: .25rem;
}
.star-group input[type="radio"] { display:none; }

.star-group label {
    cursor: pointer;
    font-size: 1.75rem;
    color: #e2e8f0;
    transition: color .15s ease, transform .15s ease;
    line-height: 1;
}
/* hover — light the star and all stars to its left (= siblings before in reversed DOM) */
.star-group label:hover,
.star-group label:hover ~ label,
.star-group input:checked ~ label {
    color: #f59e0b;
}
.star-group label:hover { transform: scale(1.2); }

/* selected state: keep colour if a sibling further right is checked */
.star-group input:checked + label { color: #f59e0b; }

/* ── Rating card ── */
.rating-card {
    background: rgba(255,255,255,.72);
    backdrop-filter: blur(10px);
    border: 1.5px solid rgba(255,255,255,.6);
    border-radius: 1rem;
    padding: 1.1rem 1.25rem;
    transition: border-color .2s, box-shadow .2s, background .2s;
}
.rating-card:focus-within {
    border-color: rgba(0,102,100,.35);
    box-shadow: 0 4px 20px rgba(0,102,100,.1);
    background: rgba(255,255,255,.92);
}

/* rating label strip */
.rating-strip {
    display: flex; justify-content: space-between;
    font-size: .62rem; font-weight: 700; letter-spacing: .03em;
    color: #94a3b8; margin-top: .4rem;
    padding: 0 .25rem;
}

/* ── Textarea (floating label variant) ── */
.comment-field {
    width: 100%; padding: 1rem 1rem .75rem;
    border: 1.5px solid #e2e8f0; border-radius: 1rem;
    font-size: .9rem; font-family: inherit;
    color: #1e293b; background: rgba(255,255,255,.8);
    outline: none; resize: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
    line-height: 1.6;
}
.comment-field:focus {
    border-color: #006664;
    box-shadow: 0 0 0 3px rgba(0,102,100,.1);
    background: #fff;
}

/* ── Progress stepper ── */
.step-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: #e2e8f0; transition: background .3s;
}
.step-dot.active { background: #006664; }

/* ── Submit button shimmer ── */
.btn-submit {
    position: relative; overflow: hidden;
    background: linear-gradient(135deg,#006664,#00a896);
    border: none; border-radius: .875rem; color: #fff;
    font-family: inherit; font-size: 1rem; font-weight: 800;
    width: 100%; padding: 1rem;
    cursor: pointer;
    box-shadow: 0 4px 18px rgba(0,102,100,.28);
    transition: transform .18s, box-shadow .18s;
}
.btn-submit::before {
    content:''; position:absolute; top:0; left:-100%; width:60%; height:100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
    transform: skewX(-20deg);
    transition: left .5s ease;
}
.btn-submit:hover::before { left:160%; }
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(0,102,100,.36); }
.btn-submit:active { transform: translateY(0); }
</style>

<div class="min-h-screen py-10 px-4">
<div class="max-w-3xl mx-auto">

    {{-- ── Hero header ── --}}
    <div class="relative rounded-3xl overflow-hidden mb-6 sr" style="transition-delay:.04s">
        <div class="bg-gradient-to-br from-[#006664] via-[#00544f] to-[#003836]
                    px-8 py-10 text-white text-center" >
            {{-- aurora blobs --}}
            <div style="position:absolute;inset:0;pointer-events:none;
                        background:radial-gradient(ellipse 60% 55% at 10% 15%,rgba(0,201,167,.25) 0%,transparent 55%),
                                   radial-gradient(ellipse 45% 50% at 90% 85%,rgba(0,150,136,.18) 0%,transparent 55%)"></div>

            <div class="relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-white/15 border border-white/20 backdrop-blur
                            flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-star text-yellow-300 text-3xl"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mb-2">
                    Evaluate Activity
                </h1>
                <p class="text-teal-200 text-sm font-medium">
                    How satisfied were you with the event experience?
                </p>
                <p class="text-teal-300/70 text-xs mt-1 italic">
                    คุณพึงพอใจกับประสบการณ์งานนี้แค่ไหน?
                </p>
            </div>
        </div>
    </div>

    @if(session('error'))
    <div class="mb-5 flex items-start gap-3 px-4 py-3.5 bg-red-50 border border-red-200
                rounded-2xl text-sm text-red-700 font-semibold sr" style="transition-delay:.06s">
        <i class="fas fa-exclamation-circle text-red-500 mt-0.5 flex-shrink-0"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- ── Form card ── --}}
    <div class="glass rounded-3xl shadow-xl overflow-hidden sr" style="transition-delay:.1s">
        <form action="{{ route('evaluate.add') }}" method="POST" id="eval-form" novalidate>
            @csrf
            <input type="hidden" name="activity_id" value="{{ $activityId }}">

            {{-- ─ Section 1: Ratings ─ --}}
            <div class="px-6 sm:px-8 pt-8 pb-6">
                <div class="flex items-center gap-2.5 mb-6">
                    <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-[#006664] to-[#00a896]
                                 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-star text-white text-xs"></i>
                    </span>
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Activity Ratings</p>
                        <p class="text-xs text-slate-400">Rate each aspect 1 (Poor) → 5 (Excellent)</p>
                    </div>
                </div>

                @php
                $ratings = [
                    'rating1' => ['en'=>'Content and Activities',        'th'=>'เนื้อหาและกิจกรรม'],
                    'rating2' => ['en'=>'Learning Outcomes',             'th'=>'ผลการเรียนรู้'],
                    'rating3' => ['en'=>'Schedule & Time Management',    'th'=>'ตารางเวลาและการบริหารเวลา'],
                    'rating4' => ['en'=>'Materials and Resources',       'th'=>'เอกสารและทรัพยากรในงาน'],
                    'rating5' => ['en'=>'Organizers & Facilitators',     'th'=>'ผู้ดำเนินรายการและผู้จัดงาน'],
                    'rating6' => ['en'=>'Interaction & Liveliness',      'th'=>'การมีส่วนร่วมและความมีชีวิตชีวา'],
                    'rating7' => ['en'=>'Venue',                         'th'=>'สถานที่จัดงาน'],
                    'rating8' => ['en'=>'Equipment (Light/Sound)',        'th'=>'อุปกรณ์ (แสง เสียง จอภาพ)'],
                ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($ratings as $name => $lbl)
                    <div class="rating-card" id="card-{{ $name }}">
                        <p class="text-sm font-bold text-slate-800 leading-snug">
                            {{ $lbl['en'] }}
                            <span class="text-red-400">*</span>
                        </p>
                        <p class="text-[.68rem] text-slate-400 mt-0.5">{{ $lbl['th'] }}</p>

                        {{-- Star input — reversed DOM, CSS sibling selector handles hover ── --}}
                        <div class="star-group mt-3" id="stars-{{ $name }}">
                            @for($v = 5; $v >= 1; $v--)
                            <input type="radio" name="{{ $name }}" id="{{ $name }}-{{ $v }}" value="{{ $v }}" required>
                            <label for="{{ $name }}-{{ $v }}" title="{{ $v }} star{{ $v > 1 ? 's' : '' }}">★</label>
                            @endfor
                        </div>

                        <div class="rating-strip">
                            <span>Poor</span>
                            <span>Excellent</span>
                        </div>

                        {{-- selected value display ── --}}
                        <p class="text-[.65rem] font-bold text-[#006664] mt-1 h-4 selected-label" id="lbl-{{ $name }}"></p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="border-t border-slate-100/80 mx-6 sm:mx-8"></div>

            {{-- ─ Section 2: Comments ─ --}}
            <div class="px-6 sm:px-8 pt-6 pb-8">
                <div class="flex items-center gap-2.5 mb-6">
                    <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-[#006664] to-[#00a896]
                                 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-comment-dots text-white text-xs"></i>
                    </span>
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Your Feedback</p>
                        <p class="text-xs text-slate-400">Share your thoughts with the organizers</p>
                    </div>
                </div>

                @php
                $comments = [
                    'comment1' => [
                        'en'       => 'What was your favourite activity in this event?',
                        'th'       => 'กิจกรรมที่คุณชอบมากที่สุดในโครงการนี้',
                        'required' => true,
                        'icon'     => 'fas fa-heart text-rose-400',
                    ],
                    'comment2' => [
                        'en'       => 'Feelings or thoughts to share with the organizers',
                        'th'       => 'ความรู้สึกหรือสิ่งที่อยากบอกกับผู้จัดงาน',
                        'required' => false,
                        'icon'     => 'fas fa-hand-holding-heart text-amber-400',
                    ],
                    'comment3' => [
                        'en'       => 'Additional comments or suggestions',
                        'th'       => 'ข้อคิดเห็นเพิ่มเติมหรือข้อเสนอแนะอื่นๆ',
                        'required' => false,
                        'icon'     => 'fas fa-lightbulb text-sky-400',
                    ],
                ];
                @endphp

                <div class="space-y-5">
                    @foreach($comments as $name => $data)
                    <div>
                        <label for="{{ $name }}"
                               class="flex items-center gap-2 text-sm font-bold text-slate-800 mb-2">
                            <i class="{{ $data['icon'] }} text-sm flex-shrink-0"></i>
                            {{ $data['en'] }}
                            @if($data['required'])
                                <span class="text-red-400 ml-0.5">*</span>
                            @else
                                <span class="text-xs font-semibold text-slate-400 ml-1">(optional)</span>
                            @endif
                        </label>
                        <p class="text-[.68rem] text-slate-400 mb-2 ml-6">{{ $data['th'] }}</p>

                        <div class="relative">
                            <textarea name="{{ $name }}" id="{{ $name }}" rows="3"
                                      maxlength="1000"
                                      {{ $data['required'] ? 'required' : '' }}
                                      placeholder="Your answer / คำตอบของคุณ…"
                                      class="comment-field"
                                      oninput="updateCharCount(this)"></textarea>
                            <p class="text-[.63rem] text-slate-300 text-right mt-1 font-medium char-count">0 / 1000</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ─ Progress dots ─ --}}
            <div class="flex items-center justify-center gap-2 pb-4">
                @for($i = 1; $i <= 8; $i++)
                <div class="step-dot" id="dot-rating{{ $i }}"></div>
                @endfor
            </div>
            <p id="progress-text" class="text-center text-xs font-bold text-slate-400 pb-3">0 / 8 rated</p>

            {{-- ─ Submit ─ --}}
            <div class="px-6 sm:px-8 pb-8">
                <button type="submit" class="btn-submit">
                    <span class="flex items-center justify-center gap-2.5">
                        <span>Submit Evaluation</span>
                        <i class="fas fa-paper-plane text-sm"></i>
                    </span>
                </button>
                <p class="text-center text-xs text-slate-400 mt-3">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Your feedback is confidential and helps us improve future activities.
                </p>
            </div>
        </form>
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

    /* ── Star rating live feedback ── */
    const ratingNames  = ['rating1','rating2','rating3','rating4','rating5','rating6','rating7','rating8'];
    const starLabels   = ['','Poor','Fair','Good','Very Good','Excellent'];
    const starColors   = ['','#ef4444','#f97316','#f59e0b','#22c55e','#006664'];
    let ratedCount = 0;

    ratingNames.forEach(function(name) {
        var inputs = document.querySelectorAll('input[name="' + name + '"]');
        inputs.forEach(function(inp) {
            inp.addEventListener('change', function() {
                var val = parseInt(this.value);
                var lbl = document.getElementById('lbl-' + name);
                var dot = document.getElementById('dot-' + name);

                /* label text */
                lbl.textContent = '★'.repeat(val) + '  ' + starLabels[val];
                lbl.style.color = starColors[val];

                /* progress dot */
                if (dot) dot.classList.add('active');

                /* count progress */
                ratedCount = ratingNames.filter(function(n) {
                    return document.querySelector('input[name="'+n+'"]:checked');
                }).length;

                var prog = document.getElementById('progress-text');
                if (prog) prog.textContent = ratedCount + ' / 8 rated';

                if (ratedCount === 8) {
                    if (prog) { prog.textContent = '✓ All ratings complete'; prog.style.color = '#006664'; }
                }
            });
        });
    });

    /* ── Char counter ── */
    document.querySelectorAll('textarea').forEach(function(ta) {
        ta.addEventListener('input', function() { updateCharCount(this); });
    });
});

function updateCharCount(el) {
    var counter = el.closest('div.relative').querySelector('.char-count');
    if (counter) counter.textContent = el.value.length + ' / 1000';
}
</script>
@endsection
