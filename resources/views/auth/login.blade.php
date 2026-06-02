<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — Mesin Absen Tazkia</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:300,400,500,600,700" rel="stylesheet" />
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --dark:    #111110;
            --dark-2:  #1c1c1a;
            --dark-3:  #2a2a27;
            --accent:  #c8a96e;
            --accent-2:#b8954e;
            --light:   #fafaf8;
            --muted:   #9ca3af;
            --border:  #e5e4df;
            --text:    #1a1a18;
            --text-2:  #6b7280;
            --radius:  14px;
            --shadow:  0 20px 60px -12px rgba(0,0,0,.12), 0 4px 16px -4px rgba(0,0,0,.08);
        }

        html, body {
            height: 100%;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: var(--light);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ── LEFT PANEL ─────────────────────────────────── */
        .panel-left {
            position: relative;
            width: 42%;
            background: var(--dark);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            overflow: hidden;
        }

        /* decorative blobs */
        .panel-left::before {
            content: '';
            position: absolute;
            top: -120px; left: -120px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(200,169,110,.18) 0%, transparent 70%);
            pointer-events: none;
        }
        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -80px; right: -100px;
            width: 340px; height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(200,169,110,.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .brand {
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 52px; height: 52px;
            background: rgba(200,169,110,.15);
            border: 1px solid rgba(200,169,110,.3);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.5rem;
        }

        .brand-icon svg {
            color: var(--accent);
        }

        .brand-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff;
            letter-spacing: -.02em;
            line-height: 1.2;
        }

        .brand-sub {
            margin-top: .35rem;
            font-size: .8rem;
            font-weight: 400;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--accent);
        }

        .panel-left-body {
            position: relative;
            z-index: 1;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .panel-tagline {
            font-size: 2rem;
            font-weight: 600;
            color: #fff;
            line-height: 1.25;
            letter-spacing: -.03em;
            margin-bottom: 1rem;
        }

        .panel-tagline span {
            color: var(--accent);
        }

        .panel-desc {
            font-size: .9rem;
            font-weight: 400;
            color: rgba(255,255,255,.45);
            line-height: 1.65;
            max-width: 300px;
        }

        /* decorative dots grid */
        .dots-grid {
            position: absolute;
            bottom: 3.5rem; left: 3rem;
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
            z-index: 0;
        }
        .dots-grid span {
            width: 3px; height: 3px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
            display: block;
        }

        .panel-footer {
            position: relative;
            z-index: 1;
        }

        .stats-row {
            display: flex;
            gap: 2rem;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
            gap: .2rem;
        }

        .stat-value {
            font-size: 1.4rem;
            font-weight: 600;
            color: #fff;
            letter-spacing: -.03em;
        }

        .stat-label {
            font-size: .72rem;
            font-weight: 400;
            color: rgba(255,255,255,.35);
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        /* ── RIGHT PANEL ─────────────────────────────────── */
        .panel-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            background: var(--light);
        }

        .form-card {
            width: 100%;
            max-width: 400px;
        }

        .form-header {
            margin-bottom: 2.5rem;
        }

        .form-eyebrow {
            font-size: .75rem;
            font-weight: 500;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--accent-2);
            margin-bottom: .75rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .form-eyebrow::before {
            content: '';
            display: block;
            width: 18px; height: 1.5px;
            background: var(--accent);
            border-radius: 2px;
        }

        .form-title {
            font-size: 1.9rem;
            font-weight: 600;
            color: var(--text);
            letter-spacing: -.04em;
            line-height: 1.2;
        }

        .form-subtitle {
            margin-top: .5rem;
            font-size: .875rem;
            color: var(--text-2);
            line-height: 1.5;
        }

        /* alerts */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: .6rem;
            padding: .85rem 1rem;
            border-radius: 10px;
            font-size: .82rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        /* form fields */
        .field {
            margin-bottom: 1.25rem;
        }

        .field label {
            display: block;
            font-size: .8rem;
            font-weight: 500;
            color: var(--text);
            margin-bottom: .5rem;
            letter-spacing: .01em;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            display: flex;
            pointer-events: none;
        }

        .field input {
            width: 100%;
            height: 48px;
            padding: 0 1rem 0 2.75rem;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: .9rem;
            font-weight: 400;
            color: var(--text);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            appearance: none;
        }

        .field input::placeholder { color: #c0bfba; }

        .field input:focus {
            border-color: var(--dark-3);
            box-shadow: 0 0 0 3px rgba(17,17,16,.07);
        }

        .field input.has-error {
            border-color: #fca5a5;
            box-shadow: 0 0 0 3px rgba(239,68,68,.08);
        }

        .field-error {
            margin-top: .35rem;
            font-size: .77rem;
            color: #dc2626;
        }

        /* password toggle */
        .btn-eye {
            position: absolute;
            right: .85rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--muted);
            display: flex;
            padding: .2rem;
            border-radius: 6px;
            transition: color .15s;
        }

        .btn-eye:hover { color: var(--text); }

        /* row: remember + forgot */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .82rem;
            color: var(--text-2);
            cursor: pointer;
            user-select: none;
        }

        .checkbox-label input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--dark);
            cursor: pointer;
            border-radius: 4px;
        }

        .link-forgot {
            font-size: .82rem;
            font-weight: 500;
            color: var(--text-2);
            text-decoration: none;
            transition: color .15s;
        }

        .link-forgot:hover { color: var(--text); }

        /* submit */
        .btn-submit {
            width: 100%;
            height: 50px;
            background: var(--dark);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: .9rem;
            font-weight: 500;
            letter-spacing: .01em;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            transition: background .2s, transform .1s, box-shadow .2s;
            box-shadow: 0 1px 3px rgba(0,0,0,.12), 0 4px 12px rgba(0,0,0,.08);
        }

        .btn-submit:hover {
            background: var(--dark-3);
            box-shadow: 0 4px 20px rgba(0,0,0,.18);
        }

        .btn-submit:active { transform: scale(.99); }

        .btn-submit.loading {
            pointer-events: none;
            opacity: .75;
        }

        /* spinner */
        @keyframes spin { to { transform: rotate(360deg); } }

        .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            display: none;
        }

        .btn-submit.loading .spinner { display: block; }
        .btn-submit.loading .btn-label { display: none; }

        /* divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            color: var(--border);
            font-size: .78rem;
            color: var(--muted);
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* form bottom */
        .form-bottom {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            font-size: .8rem;
            color: var(--text-2);
        }

        .form-bottom a {
            color: var(--text);
            font-weight: 500;
            text-decoration: none;
        }

        .form-bottom a:hover { text-decoration: underline; }

        /* responsive */
        @media (max-width: 768px) {
            .panel-left { display: none; }
            .panel-right { padding: 2rem 1.25rem; background: #fff; }
            .form-card { max-width: 100%; }
        }

        /* fade-in animation */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .panel-right { animation: fadeUp .5s ease both; }
    </style>
</head>
<body>
<div class="wrapper">

    {{-- ── LEFT PANEL ── --}}
    <div class="panel-left">

        <div class="brand">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"
                          d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 5v5l3 3"/>
                    <circle cx="12" cy="12" r="1" fill="currentColor"/>
                </svg>
            </div>
            <div class="brand-name">Mesin Absen</div>
            <div class="brand-sub">Universtias Tazkia</div>
        </div>

        <div class="panel-left-body">
            <p class="panel-tagline">
                Kelola kehadiran<br>
                dengan <span>presisi</span><br>
                dan kemudahan.
            </p>
            <p class="panel-desc">
                Sistem absensi terpadu untuk mencatat, memantau,
                dan menganalisis kehadiran secara real-time.
            </p>
        </div>

        {{-- dots decoration --}}
        <div class="dots-grid" aria-hidden="true">
            @for ($r = 0; $r < 4; $r++)
                @for ($c = 0; $c < 6; $c++)
                    <span></span>
                @endfor
            @endfor
        </div>

        <div class="panel-footer">
            <div class="stats-row">
                <div class="stat-item">
                    <span class="stat-value">24/7</span>
                    <span class="stat-label">Monitoring</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">Real&#8209;time</span>
                    <span class="stat-label">Laporan</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">Akurat</span>
                    <span class="stat-label">Data</span>
                </div>
            </div>
        </div>

    </div>{{-- /panel-left --}}

    {{-- ── RIGHT PANEL ── --}}
    <div class="panel-right">
        <div class="form-card">

            <div class="form-header">
                <div class="form-eyebrow">Portal Absensi</div>
                <h1 class="form-title">Selamat datang<br>kembali</h1>
                <p class="form-subtitle">Masuk dengan akun yang telah terdaftar.</p>
            </div>

            {{-- session error / success --}}
            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:.05rem">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/>
                        <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M12 8v4M12 16h.01"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:.05rem">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.8"/>
                        <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M8 12l3 3 5-5"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
                @csrf

                {{-- Username / Email --}}
                <div class="field">
                    <label for="email">Email atau Username</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                      d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@tazkia.ac.id"
                            autocomplete="username"
                            class="{{ $errors->has('email') ? 'has-error' : '' }}"
                            autofocus
                        >
                    </div>
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor" stroke-width="1.7"/>
                                <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                      d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                <circle cx="12" cy="16" r="1" fill="currentColor"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            class="{{ $errors->has('password') ? 'has-error' : '' }}"
                        >
                        <button type="button" class="btn-eye" id="btnEye" aria-label="Tampilkan password">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                      d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember + Forgot --}}
                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="link-forgot">Lupa kata sandi?</a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit" id="btnSubmit">
                    <span class="spinner"></span>
                    <span class="btn-label">Masuk</span>
                    <svg class="btn-label" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                              d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </button>

            </form>

            <div class="form-bottom">
                <span>&copy; {{ date('Y') }} Universtias Tazkia &mdash; Sistem Absensi</span>
            </div>

        </div>
    </div>{{-- /panel-right --}}

</div>

<script>
    // password toggle
    const btnEye  = document.getElementById('btnEye');
    const pwInput = document.getElementById('password');
    btnEye.addEventListener('click', () => {
        const show = pwInput.type === 'password';
        pwInput.type = show ? 'text' : 'password';
        btnEye.innerHTML = show
            ? `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                      d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                <line x1="1" y1="1" x2="23" y2="23" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
               </svg>`
            : `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                      d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/>
               </svg>`;
    });

    // loading state on submit
    const form    = document.getElementById('loginForm');
    const btnSub  = document.getElementById('btnSubmit');
    form.addEventListener('submit', () => {
        btnSub.classList.add('loading');
    });
</script>
</body>
</html>
