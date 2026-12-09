<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SLGE</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/1bb5ad3a1b.js" crossorigin="anonymous" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=K2D:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ─── Base ─── */
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'K2D', sans-serif;
            margin: 0; padding: 0;
            min-height: 100svh;
            display: flex;
            background: #f8fafc;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── Left brand panel ─── */
        .brand-panel {
            position: relative;
            flex: 1;
            display: none; /* hidden on mobile */
            background: linear-gradient(145deg, #006664 0%, #004d4b 45%, #003836 100%);
            overflow: hidden;
        }
        @media (min-width: 1024px) { .brand-panel { display: flex; flex-direction: column; } }

        /* mesh glow blobs — 21st.dev aurora style */
        .brand-panel::before {
            content: '';
            position: absolute; inset: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 70% 55% at 10% 15%, rgba(0,201,167,.30) 0%, transparent 55%),
                radial-gradient(ellipse 55% 60% at 90% 85%, rgba(0,150,136,.22) 0%, transparent 55%),
                radial-gradient(ellipse 40% 40% at 55% 45%, rgba(0,166,150,.12) 0%, transparent 60%);
        }
        /* large decorative ring */
        .brand-panel::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,.07);
            right: -160px; bottom: -160px;
            pointer-events: none;
        }
        .brand-ring-2 {
            position: absolute;
            width: 300px; height: 300px; border-radius: 50%;
            border: 1px solid rgba(255,255,255,.06);
            right: -60px; bottom: -60px;
        }

        /* ─── Right form panel ─── */
        .form-panel {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            /* subtle background matches index page vibe */
            background: rgba(248,250,252,1);
        }
        @media (min-width: 1024px) {
            .form-panel { width: 460px; flex-shrink: 0; }
        }

        /* ─── Form card  (21st.dev "glass card" pattern) ─── */
        .form-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 1.5rem;
            box-shadow: 0 4px 32px rgba(0,0,0,.06), 0 1px 4px rgba(0,0,0,.04);
            padding: 2.5rem 2rem;
        }
        @media (min-width: 640px) { .form-card { padding: 2.75rem 2.5rem; } }

        /* ─── Floating label inputs  (21st.dev "floating label" component) ─── */
        .input-group { position: relative; }
        .input-field {
            width: 100%;
            height: 52px;
            padding: 1.25rem .9rem .4rem 2.75rem;
            border: 1.5px solid #e2e8f0;
            border-radius: .875rem;
            font-size: .9rem;
            font-family: inherit;
            color: #1e293b;
            background: #f8fafc;
            outline: none;
            transition: border-color .2s, background .2s, box-shadow .2s;
            -webkit-appearance: none;
        }
        .input-field:focus {
            border-color: #006664;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0,102,100,.1);
        }
        .input-field.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,.1);
        }
        .input-label {
            position: absolute;
            left: 2.75rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: .9rem;
            color: #94a3b8;
            pointer-events: none;
            transition: all .18s cubic-bezier(.4,0,.2,1);
            background: transparent;
        }
        /* float up when focused or has value */
        .input-field:focus ~ .input-label,
        .input-field:not(:placeholder-shown) ~ .input-label {
            top: .55rem;
            transform: none;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .04em;
            color: #006664;
            text-transform: uppercase;
        }
        .input-icon {
            position: absolute;
            left: .875rem;
            top: 50%;
            transform: translateY(-50%);
            color: #cbd5e1;
            font-size: .9rem;
            pointer-events: none;
            transition: color .2s;
        }
        .input-field:focus ~ .input-label ~ .input-icon,
        .input-field:focus + * + .input-icon { color: #006664; }
        .input-toggle {
            position: absolute;
            right: .875rem;
            top: 50%;
            transform: translateY(-50%);
            color: #cbd5e1;
            background: none; border: none; cursor: pointer;
            padding: .25rem;
            transition: color .2s;
            font-size: .9rem;
        }
        .input-toggle:hover { color: #006664; }

        /* ─── Submit button  (21st.dev "shimmer button" style) ─── */
        .btn-login {
            width: 100%;
            height: 50px;
            border-radius: .875rem;
            background: linear-gradient(135deg, #006664, #00a896);
            color: #fff;
            font-family: inherit;
            font-size: .95rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform .18s, box-shadow .18s;
            box-shadow: 0 4px 16px rgba(0,102,100,.28);
        }
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
            transform: skewX(-20deg);
            transition: left .5s ease;
        }
        .btn-login:hover::before { left: 160%; }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 22px rgba(0,102,100,.36);
        }
        .btn-login:active { transform: translateY(0); }

        /* ─── Info box ─── */
        .info-box {
            display: flex; align-items: flex-start; gap: .6rem;
            padding: .75rem .9rem;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: .75rem;
            font-size: .78rem;
            color: #166534;
            line-height: 1.5;
        }

        /* ─── Error toast  (21st.dev "notification" style) ─── */
        .error-toast {
            position: fixed;
            top: 1.25rem;
            left: 50%;
            transform: translateX(-50%) translateY(-12px);
            z-index: 9999;
            background: #fff;
            border-left: 4px solid #ef4444;
            border-radius: .875rem;
            box-shadow: 0 8px 30px rgba(0,0,0,.12);
            padding: .9rem 1.1rem;
            display: flex; align-items: flex-start; gap: .75rem;
            width: calc(100% - 2rem);
            max-width: 420px;
            animation: toastIn .45s cubic-bezier(.16,1,.3,1) forwards;
        }
        @keyframes toastIn {
            to { transform: translateX(-50%) translateY(0); opacity: 1; }
        }
        .toast-out {
            transition: opacity .4s, transform .4s;
            opacity: 0 !important;
            transform: translateX(-50%) translateY(-12px) !important;
        }

        /* ─── Divider ─── */
        .divider { display: flex; align-items: center; gap: .75rem; color: #cbd5e1; font-size: .72rem; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }
    </style>
</head>
<body>

    <!-- ══════════════════════════════════════════════
         ERROR TOAST
    ══════════════════════════════════════════════ -->
    @if($errors->any())
    <div id="error-toast" class="error-toast" role="alert">
        <i class="fas fa-exclamation-circle text-red-500 text-lg mt-0.5 flex-shrink-0"></i>
        <div>
            <p class="text-sm font-bold text-slate-800 mb-0.5">Login failed</p>
            @foreach($errors->all() as $error)
                <p class="text-xs text-slate-500">{{ $error }}</p>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ══════════════════════════════════════════════
         LEFT — Brand panel  (desktop only)
    ══════════════════════════════════════════════ -->
    <div class="brand-panel">
        <div class="brand-ring-2"></div>

        <!-- Content -->
        <div class="relative z-10 flex flex-col justify-between h-full p-10 xl:p-14">

            <!-- Top: Logo -->
            <div>
                <img src="{{ asset('img/logos/solgen/slges logo white.png') }}"
                     alt="SLGES" class="h-12 w-auto object-contain" loading="lazy" decoding="async">
            </div>

            <!-- Middle: Headline -->
            <div>
                <p class="text-teal-300 text-sm font-semibold uppercase tracking-widest mb-4">
                    SOLGEN e-Service
                </p>
                <h2 class="text-white font-extrabold leading-tight mb-5"
                    style="font-size: clamp(2rem, 3vw, 2.75rem);">
                    Your gateway to<br>academic excellence
                </h2>
                <p class="text-teal-200/80 text-base leading-relaxed max-w-xs">
                    Manage check-ins, view passport scores, book rooms, and download certificates — all in one place.
                </p>

                <!-- Feature pills -->
                <div class="flex flex-wrap gap-2.5 mt-8">
                    @foreach(['Check-in','Certificate','Room Booking','Activity Schedule'] as $feat)
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full
                                 bg-white/10 border border-white/15 text-white text-xs font-semibold">
                        <i class="fas fa-check text-teal-300 text-[.6rem]"></i>
                        {{ $feat }}
                    </span>
                    @endforeach
                </div>
            </div>

            <!-- Bottom: Copyright -->
            <p class="text-teal-200/40 text-xs">
                School of Languages and General Education · Walailak University
            </p>
        </div>
    </div>

    <!-- ══════════════════════════════════════════════
         RIGHT — Form panel
    ══════════════════════════════════════════════ -->
    <div class="form-panel">
        <div class="form-card" id="form-card">

            <!-- Header -->
            <div class="text-center mb-7">
                <!-- Logo for mobile (hidden on desktop where left panel shows it) -->
                <div class="lg:hidden mb-5">
                    <img src="{{ asset('img/logos/solgen/SOLGEN-02.png') }}"
                         alt="SOLGEN" class="h-12 w-auto object-contain mx-auto" loading="lazy" decoding="async">
                </div>

                <!-- Avatar icon -->
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#e6f4f4] to-[#cdeeed]
                            flex items-center justify-center mx-auto mb-4 shadow-sm">
                    <i class="fas fa-user text-2xl text-[#006664]"></i>
                </div>

                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Welcome back</h1>
                <p class="text-slate-400 text-sm mt-1">Sign in to your SLGE account</p>
            </div>

            <!-- Info hint -->
            <div class="info-box mb-6">
                <i class="fas fa-info-circle text-emerald-500 flex-shrink-0 mt-0.5"></i>
                <p>Use your <strong>Student ID</strong> and <strong>last 5 digits</strong> of your Citizen ID as password.</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Student ID -->
                <div class="input-group">
                    <input id="studentcode" type="text" name="studentcode"
                           value="{{ old('studentcode') }}"
                           placeholder=" "
                           required autofocus autocomplete="username"
                           class="input-field {{ $errors->has('studentcode') ? 'error' : '' }}">
                    <label for="studentcode" class="input-label">Student ID</label>
                    <i class="fas fa-id-card input-icon"></i>
                </div>

                <!-- Password -->
                <div class="input-group">
                    <input id="citizenid" type="password" name="citizenid"
                           placeholder=" "
                           required autocomplete="current-password"
                           class="input-field {{ $errors->has('citizenid') ? 'error' : '' }}"
                           style="padding-right:3rem">
                    <label for="citizenid" class="input-label">Password (WUPass)</label>
                    <i class="fas fa-lock input-icon"></i>
                    <button type="button" class="input-toggle" id="pw-toggle" aria-label="Toggle password">
                        <i class="fa-regular fa-eye" id="toggle-icon"></i>
                    </button>
                </div>

                <!-- Submit -->
                <div class="pt-2">
                    <button type="submit" class="btn-login">
                        <span id="btn-text">Sign in</span>
                    </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="divider my-6">or</div>

            <!-- Footer -->
            <p class="text-center text-xs text-slate-400 leading-relaxed">
                Having trouble signing in?<br>
                Contact <span class="font-semibold text-slate-500">ext. 72401</span>
            </p>
        </div>
    </div>

    <script>
        /* ── Error toast auto-dismiss ── */
        document.addEventListener('DOMContentLoaded', function () {
            var toast = document.getElementById('error-toast');
            if (toast) {
                setTimeout(function () {
                    toast.classList.add('toast-out');
                    setTimeout(function () { toast.remove(); }, 400);
                }, 4500);
            }
        });

        /* ── Password toggle ── */
        document.getElementById('pw-toggle').addEventListener('click', function () {
            var input = document.getElementById('citizenid');
            var icon  = document.getElementById('toggle-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });

        /* ── Button loading state on submit ── */
        document.querySelector('form').addEventListener('submit', function () {
            var btn  = document.querySelector('.btn-login');
            var text = document.getElementById('btn-text');
            if (btn && text) {
                btn.disabled = true;
                text.innerHTML = '<i class="fas fa-circle-notch fa-spin mr-2"></i>Signing in…';
            }
        });
    </script>
</body>
</html>
