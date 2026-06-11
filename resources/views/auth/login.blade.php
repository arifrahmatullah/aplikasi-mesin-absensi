<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Mesin Absen Tazkia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #111110;
        }

        /* ── Left Panel ── */
        .panel-left {
            width: 45%;
            background: #111110;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 64px 56px;
            position: relative;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            top: -120px; left: -120px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(200,169,110,0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            bottom: -80px; right: -60px;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(200,169,110,0.05) 0%, transparent 70%);
            border-radius: 50%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 64px;
            z-index: 1;
        }

        .brand-icon {
             width: 40px; height: 40px;
            background: linear-gradient(135deg, #C8A96E, #E8C98A);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }

        .brand-icon svg { width: 22px; height: 22px; }

        .brand-name {
            font-size: 14px;
            font-weight: 600;
            color: #FAFAF8;
            letter-spacing: 0.5px;
        }

        .brand-sub {
            font-size: 11px;
            color: #666;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .hero { z-index: 1; }

        .hero-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #C8A96E;
            background: rgba(200,169,110,0.1);
            border: 1px solid rgba(200,169,110,0.2);
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 24px;
        }

        .hero-title {
            font-size: 36px;
            font-weight: 700;
            color: #FAFAF8;
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .hero-title span { color: #C8A96E; }

        .hero-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.7;
            max-width: 340px;
            margin-bottom: 48px;
        }

        .features {
            display: flex;
            flex-direction: column;
            gap: 16px;
            z-index: 1;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .feature-dot {
            width: 6px; height: 6px;
            background: #C8A96E;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .feature-text {
            font-size: 13px;
            color: #888;
        }

        .divider-v {
            width: 1px;
            background: linear-gradient(to bottom, transparent, rgba(200,169,110,0.2), transparent);
            flex-shrink: 0;
        }

        /* ── Right Panel ── */
        .panel-right {
            flex: 1;
            background: #FAFAF8;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 64px 56px;
        }

        .form-container {
            width: 100%;
            max-width: 380px;
            animation: fadeUp 0.5s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-heading {
            margin-bottom: 36px;
        }

        .form-heading h1 {
            font-size: 26px;
            font-weight: 700;
            color: #111110;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .form-heading p {
            font-size: 14px;
            color: #888;
        }

        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: 13px;
            color: #DC2626;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1.5px solid #E5E4E0;
            border-radius: 10px;
            background: #fff;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: #111110;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            border-color: #C8A96E;
            box-shadow: 0 0 0 3px rgba(200,169,110,0.12);
        }

        .form-input::placeholder { color: #BBB; }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-input { padding-right: 44px; }

        .toggle-pw {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            cursor: pointer;
            color: #AAA;
            padding: 4px;
            line-height: 0;
            transition: color 0.15s;
        }

        .toggle-pw:hover { color: #666; }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #666;
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: #C8A96E;
            cursor: pointer;
        }

        .forgot-link {
            font-size: 13px;
            color: #C8A96E;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.15s;
        }

        .forgot-link:hover { opacity: 0.75; }

        .btn-submit {
            width: 100%;
            height: 48px;
            background: linear-gradient(135deg, #C8A96E, #B8955A);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.3px;
            transition: opacity 0.2s, transform 0.15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        .btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-submit:active { transform: translateY(0); }

        .btn-submit.loading .spinner { display: inline-block; }
        .btn-submit.loading .btn-text { display: none; }
        .btn-submit .spinner { display: none; }

        .spinner {
            width: 18px; height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .footer-note {
            margin-top: 36px;
            text-align: center;
            font-size: 12px;
            color: #BBB;
        }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .panel-left { width: 100%; padding: 40px 32px 32px; }
            .hero-title { font-size: 26px; }
            .divider-v { display: none; }
            .panel-right { padding: 40px 32px; }
        }
    </style>
</head>
<body>

    <!-- Left Panel -->
    <div class="panel-left">
        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="#111110" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2C9.8 2 8 3.8 8 6v1"/>
                    <path d="M12 2c2.2 0 4 1.8 4 4v1"/>
                    <path d="M9 9v7c0 1.1.9 2 2 2h2c1.1 0 2-.9 2-2V9"/>
                    <path d="M6 11c-.6 0-1-.4-1-1V8c0-.6.4-1 1-1"/>
                    <path d="M18 11c.6 0 1-.4 1-1V8c0-.6-.4-1-1-1"/>
                    <path d="M12 18v4"/>
                    <path d="M9 22h6"/>
                </svg>
            </div>
            <div>
                <div class="brand-name">Mesin Absen</div>
                <div class="brand-sub">Universitas Tazkia</div>
            </div>
        </div>

        <div class="hero">
            <div class="hero-tag">Sistem Kehadiran</div>
            <h1 class="hero-title">
                Pantau absensi<br>
                secara <span>real-time</span>
            </h1>
            <p class="hero-desc">
                Integrasi langsung dengan mesin fingerprint ZKTeco.
                Data kehadiran tersinkronisasi otomatis setiap saat.
            </p>
        </div>

        <div class="features">
            <div class="feature-item">
                <div class="feature-dot"></div>
                <span class="feature-text">Protokol iClock Push Communication</span>
            </div>
            <div class="feature-item">
                <div class="feature-dot"></div>
                <span class="feature-text">Sinkronisasi sidik jari multi-mesin</span>
            </div>
            <div class="feature-item">
                <div class="feature-dot"></div>
                <span class="feature-text">Dashboard monitoring kehadiran</span>
            </div>
        </div>
    </div>

    <div class="divider-v"></div>

    <!-- Right Panel -->
    <div class="panel-right">
        <div class="form-container">
            <div class="form-heading">
                <h1>Selamat datang</h1>
                <p>Masuk untuk mengakses dashboard absensi</p>
            </div>

            @if (session('status'))
                <div class="alert-error" style="background:#F0FDF4;border-color:#BBF7D0;color:#16A34A;">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input
                        id="email"
                        class="form-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@tazkia.ac.id"
                        required
                        autofocus
                        autocomplete="username"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            id="password"
                            class="form-input"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="toggle-pw" onclick="togglePassword()" title="Tampilkan password">
                            <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-row">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember">
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="spinner"></span>
                    <span class="btn-text">Masuk</span>
                </button>
            </form>

            <div class="footer-note">
                Universitas Tazkia &nbsp;·&nbsp; Sistem Absensi Terintegrasi
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pw = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            const isText = pw.type === 'text';
            pw.type = isText ? 'password' : 'text';
            icon.innerHTML = isText
                ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
                : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
        }

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.classList.add('loading');
        });
    </script>
</body>
</html>
