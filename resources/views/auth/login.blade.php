<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Mancal Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --cream: #FAF7F2;
            --ink: #1A1714;
            --gold: #B8924A;
            --gold-light: #D4AA6A;
            --muted: #8A8279;
            --border: #E8E2D9;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--ink);
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ── PANEL KIRI — dekoratif ── */
        .left-panel {
            flex: 1;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 52px 56px;
            overflow: hidden;
        }

        /* Noise texture overlay */
        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(184,146,74,.18) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(184,146,74,.1) 0%, transparent 50%);
            z-index: 0;
        }

        /* Grid pattern */
        .left-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 48px 48px;
            z-index: 0;
        }

        .left-top, .left-mid, .left-bottom { position: relative; z-index: 1; }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .left-brand-logo {
            width: 40px; height: 40px;
            border: 1px solid rgba(184,146,74,.4);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
        }
        .left-brand-logo img {
            height: 28px;
            width: auto;
        }
        .left-brand-logo-fallback {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--gold);
        }
        .left-brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: rgba(250,247,242,.9);
            letter-spacing: .03em;
        }

        .left-mid {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .left-tag {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: .68rem;
            letter-spacing: .2em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 24px;
        }
        .left-tag::before {
            content: '';
            display: block;
            width: 28px; height: 1px;
            background: var(--gold);
        }
        .left-headline {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.4rem, 3.5vw, 3.6rem);
            font-weight: 600;
            color: var(--cream);
            line-height: 1.1;
            margin-bottom: 20px;
        }
        .left-headline em {
            font-style: italic;
            color: var(--gold);
        }
        .left-sub {
            font-size: .9rem;
            color: rgba(250,247,242,.4);
            line-height: 1.7;
            max-width: 340px;
        }

        .left-decorative {
            display: flex;
            gap: 16px;
            margin-top: 40px;
        }
        .deco-card {
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 2px;
            padding: 16px 20px;
            background: rgba(255,255,255,.03);
            flex: 1;
        }
        .deco-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            color: var(--gold);
            font-weight: 600;
            line-height: 1;
            margin-bottom: 4px;
        }
        .deco-label {
            font-size: .7rem;
            color: rgba(250,247,242,.3);
            letter-spacing: .06em;
        }

        .left-bottom {
            font-size: .75rem;
            color: rgba(250,247,242,.2);
            letter-spacing: .04em;
        }

        /* ── PANEL KANAN — form ── */
        .right-panel {
            width: 460px;
            flex-shrink: 0;
            background: var(--cream);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 64px 52px;
            position: relative;
        }

        /* Garis emas tipis di kiri panel kanan */
        .right-panel::before {
            content: '';
            position: absolute;
            left: 0; top: 10%; bottom: 10%;
            width: 1px;
            background: linear-gradient(to bottom, transparent, var(--gold), transparent);
            opacity: .3;
        }

        .form-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: .68rem;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: var(--gold);
            font-weight: 500;
            margin-bottom: 12px;
        }
        .form-eyebrow::before {
            content: '';
            display: block;
            width: 20px; height: 1px;
            background: var(--gold);
        }

        .form-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.4rem;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.1;
            margin-bottom: 8px;
        }
        .form-sub {
            font-size: .85rem;
            color: var(--muted);
            margin-bottom: 40px;
        }

        .form-group { margin-bottom: 22px; }
        .form-label {
            display: block;
            font-size: .72rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            font-weight: 500;
            color: var(--ink);
            margin-bottom: 8px;
        }
        .form-input {
            width: 100%;
            border: 1px solid var(--border);
            background: white;
            border-radius: 2px;
            padding: 12px 16px;
            font-size: .9rem;
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(184,146,74,.12);
        }
        .form-input.error { border-color: #e53e3e; }
        .form-error {
            font-size: .78rem;
            color: #e53e3e;
            margin-top: 6px;
        }

        .form-remember {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }
        .form-checkbox {
            width: 16px; height: 16px;
            border: 1px solid var(--border);
            border-radius: 1px;
            cursor: pointer;
            accent-color: var(--gold);
        }
        .form-remember-label {
            font-size: .82rem;
            color: var(--muted);
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            background: var(--ink);
            color: var(--cream);
            border: none;
            border-radius: 2px;
            padding: 14px;
            font-family: 'DM Sans', sans-serif;
            font-size: .82rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            font-weight: 500;
            cursor: pointer;
            transition: background .25s, transform .2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            background: var(--gold);
            transform: translateY(-1px);
        }
        .btn-submit:active { transform: none; }

        .form-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
        }
        .form-divider::before,
        .form-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        .form-divider span {
            font-size: .7rem;
            color: var(--muted);
            letter-spacing: .06em;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: .78rem;
            color: var(--muted);
            text-decoration: none;
            letter-spacing: .04em;
            transition: color .2s;
        }
        .back-link:hover { color: var(--ink); }
        .back-link::before { content: '←'; }

        /* Alert error session */
        .alert-error {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 2px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: .83rem;
            color: #c53030;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 900px) {
            .left-panel { display: none; }
            .right-panel {
                width: 100%;
                padding: 48px 32px;
                min-height: 100vh;
            }
            .right-panel::before { display: none; }
            body { background: var(--cream); }
        }

        /* ── MASUK ANIMASI ── */
        .right-panel > * {
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp .5s ease forwards;
        }
        .right-panel > *:nth-child(1) { animation-delay: .1s; }
        .right-panel > *:nth-child(2) { animation-delay: .18s; }
        .right-panel > *:nth-child(3) { animation-delay: .24s; }
        .right-panel > *:nth-child(4) { animation-delay: .3s; }
        .right-panel > *:nth-child(5) { animation-delay: .36s; }

        @keyframes fadeUp {
            to { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>

    {{-- ── PANEL KIRI ── --}}
    <div class="left-panel">
        <div class="left-top">
            <div class="left-brand">
                <div class="left-brand-logo">
                    {{-- Ganti dengan logo jika ada --}}
                    <img src="{{ asset('images/logo-mancal.png') }}" alt="Logo">
                    <!-- <span class="left-brand-logo-fallback">M</span> -->
                </div>
                <span class="left-brand-name">Mancal Store</span>
            </div>
        </div>

        <div class="left-mid">
            <div class="left-tag">Admin Panel</div>
            <h1 class="left-headline">
                Kelola Bisnis<br>Anda dengan<br><em>Lebih Mudah</em>
            </h1>
            <p class="left-sub">
                Pantau pesanan, kelola produksi, dan perbarui konten website Anda dari satu tempat.
            </p>

            <div class="left-decorative">
                <div class="deco-card">
                    <div class="deco-num">500+</div>
                    <div class="deco-label">Pesanan Selesai</div>
                </div>
                <div class="deco-card">
                    <div class="deco-num">100%</div>
                    <div class="deco-label">Kepuasan</div>
                </div>
                <div class="deco-card">
                    <div class="deco-num">5★</div>
                    <div class="deco-label">Rating</div>
                </div>
            </div>
        </div>

        <div class="left-bottom">
            &copy; {{ date('Y') }} Mancal Store. Semua hak dilindungi.
        </div>
    </div>

    {{-- ── PANEL KANAN (FORM) ── --}}
    <div class="right-panel">

        <div class="form-eyebrow">Masuk ke Sistem</div>

        <h2 class="form-title">Selamat<br>Datang Kembali</h2>
        <p class="form-sub">Masukkan kredensial admin Anda untuk melanjutkan.</p>

        {{-- Error session --}}
        @if($errors->any())
        <div class="alert-error">
            Email atau password yang Anda masukkan salah.
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       required autocomplete="email"
                       placeholder="admin@mancalstore.com"
                       class="form-input @error('email') error @enderror">
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password"
                       required autocomplete="current-password"
                       placeholder="••••••••"
                       class="form-input @error('password') error @enderror">
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-remember">
                <input type="checkbox" id="remember" name="remember" class="form-checkbox"
                       {{ old('remember') ? 'checked' : '' }}>
                <label for="remember" class="form-remember-label">Ingat saya di perangkat ini</label>
            </div>

            <button type="submit" class="btn-submit">
                <span>Masuk ke Dashboard</span>
                <span>→</span>
            </button>
        </form>

        <div class="form-divider"><span>atau</span></div>

        <a href="{{ route('home') }}" class="back-link">Kembali ke Beranda</a>

    </div>

</body>
</html>