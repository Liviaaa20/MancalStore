<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mancal Store — Bordir & Konveksi Premium')</title>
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

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            margin: 0;
        }

        .font-display { font-family: 'Cormorant Garamond', serif; }

        /* ── Navbar ── */
        #navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            background: rgba(250, 247, 242, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid transparent;
            transition: border-color .3s, box-shadow .3s;
        }
        #navbar.scrolled {
            border-color: var(--border);
            box-shadow: 0 1px 24px rgba(26,23,20,.06);
        }
        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 32px;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-logo img {
            height: 44px;
            width: auto;
            display: block;
        }
        .nav-logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--ink);
            letter-spacing: .02em;
            text-decoration: none;
        }
        .nav-logo-text span { color: var(--gold); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 36px;
            list-style: none;
            margin: 0; padding: 0;
        }
        .nav-links a {
            font-size: .825rem;
            font-weight: 500;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -3px; left: 0;
            width: 0; height: 1px;
            background: var(--gold);
            transition: width .3s;
        }
        .nav-links a:hover { color: var(--ink); }
        .nav-links a:hover::after { width: 100%; }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--ink);
            color: var(--cream) !important;
            padding: 10px 22px;
            border-radius: 2px;
            font-size: .8rem !important;
            letter-spacing: .1em !important;
            text-transform: uppercase !important;
            font-weight: 500 !important;
            text-decoration: none;
            transition: background .2s, transform .2s !important;
        }
        .btn-cta::after { display: none !important; }
        .btn-cta:hover { background: var(--gold) !important; color: white !important; transform: translateY(-1px); }

        .btn-login {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--border);
            color: var(--muted) !important;
            padding: 9px 18px;
            border-radius: 2px;
            font-size: .75rem !important;
            letter-spacing: .08em !important;
            text-transform: uppercase !important;
            text-decoration: none;
            transition: border-color .2s, color .2s !important;
        }
        .btn-login::after { display: none !important; }
        .btn-login:hover { border-color: var(--ink); color: var(--ink) !important; }

        /* Mobile menu toggle */
        .nav-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 4px;
        }
        .nav-toggle span {
            display: block;
            width: 22px; height: 1.5px;
            background: var(--ink);
            transition: .3s;
        }

        /* ── Footer ── */
        footer {
            background: var(--ink);
            color: rgba(250,247,242,.6);
        }
        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 72px 32px 40px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 48px;
            padding-bottom: 48px;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .footer-brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.5rem;
            color: var(--cream);
            margin-bottom: 12px;
            display: block;
        }
        .footer-desc {
            font-size: .875rem;
            line-height: 1.7;
            margin-bottom: 24px;
        }
        .footer-social { display: flex; gap: 12px; }
        .footer-social a {
            width: 36px; height: 36px;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 2px;
            display: flex; align-items: center; justify-content: center;
            color: rgba(250,247,242,.5);
            font-size: .8rem;
            text-decoration: none;
            transition: border-color .2s, color .2s;
        }
        .footer-social a:hover { border-color: var(--gold); color: var(--gold); }
        .footer-heading {
            font-size: .7rem;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--cream);
            margin-bottom: 20px;
            font-weight: 500;
        }
        .footer-list { list-style: none; margin: 0; padding: 0; }
        .footer-list li { margin-bottom: 10px; }
        .footer-list a, .footer-list span {
            font-size: .85rem;
            color: rgba(250,247,242,.5);
            text-decoration: none;
            transition: color .2s;
        }
        .footer-list a:hover { color: var(--gold); }
        .footer-bottom {
            padding-top: 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: .78rem;
        }
        .gold-dot {
            display: inline-block;
            width: 6px; height: 6px;
            background: var(--gold);
            border-radius: 50%;
            margin: 0 8px;
            vertical-align: middle;
        }

        /* ── Scroll animation ── */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .7s ease, transform .7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: none;
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .nav-toggle { display: flex; }
            .footer-grid { grid-template-columns: 1fr; gap: 32px; }
            .footer-bottom { flex-direction: column; gap: 8px; text-align: center; }
            .nav-inner { padding: 0 20px; }
        }
    </style>
</head>
<body>

    {{-- ── NAVBAR ── --}}
    <nav id="navbar">
        <div class="nav-inner">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="nav-logo" aria-label="Mancal Store">
                {{-- Ganti src berikut dengan path logo Anda --}}
                <img src="{{ asset('images/logo-mancal.png') }}" alt="Mancal Store">
                <!-- <span class="nav-logo-text">Mancal<span>.</span></span> -->
            </a>

            {{-- Links --}}
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#testimoni">Testimoni</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#kontak" class="btn-cta">Hubungi Kami</a></li>
                <li><a href="{{ route('login') }}" class="btn-login">Login</a></li>
            </ul>

            <button class="nav-toggle" id="nav-toggle" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" style="display:none; background:var(--cream); border-top:1px solid var(--border); padding:16px 20px 24px;">
            <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:16px;">
                <li><a href="{{ route('home') }}" style="color:var(--ink);text-decoration:none;font-size:.9rem;">Beranda</a></li>
                <li><a href="#layanan"    style="color:var(--ink);text-decoration:none;font-size:.9rem;">Layanan</a></li>
                <li><a href="#portfolio"  style="color:var(--ink);text-decoration:none;font-size:.9rem;">Portfolio</a></li>
                <li><a href="#testimoni"  style="color:var(--ink);text-decoration:none;font-size:.9rem;">Testimoni</a></li>
                <li><a href="#blog"       style="color:var(--ink);text-decoration:none;font-size:.9rem;">Blog</a></li>
                <li><a href="#kontak"     style="color:var(--ink);text-decoration:none;font-size:.9rem;">Hubungi Kami</a></li>
                <li><a href="{{ route('login') }}" style="color:var(--muted);text-decoration:none;font-size:.85rem;">Login Admin</a></li>
            </ul>
        </div>
    </nav>

    {{-- ── MAIN ── --}}
    <main style="padding-top:72px;">
        @yield('content')
    </main>

    {{-- ── FOOTER ── --}}
    <footer id="kontak">
        <div class="footer-inner">
            <div class="footer-grid">
                {{-- Brand --}}
                <div>
                    <span class="footer-brand-name">{{ $companyName ?? 'Mancal Store' }}</span>
                    <p class="footer-desc">{{ $companyDescription ?? 'Spesialis bordir komputer dan konveksi pakaian berkualitas tinggi. Melayani pesanan custom dengan hasil terbaik.' }}</p>
                    <div class="footer-social">
                        @if(!empty($socialInstagram))
                        <a href="https://instagram.com/{{ ltrim($socialInstagram,'@') }}" target="_blank" title="Instagram">IG</a>
                        @endif
                        @if(!empty($socialFacebook))
                        <a href="{{ $socialFacebook }}" target="_blank" title="Facebook">FB</a>
                        @endif
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$companyPhone ?? '') }}" target="_blank" title="WhatsApp">WA</a>
                    </div>
                </div>

                {{-- Kontak --}}
                <div>
                    <p class="footer-heading">Kontak</p>
                    <ul class="footer-list">
                        @if(!empty($companyPhone))
                        <li><a href="tel:{{ $companyPhone }}">{{ $companyPhone }}</a></li>
                        @endif
                        @if(!empty($companyEmail))
                        <li><a href="mailto:{{ $companyEmail }}">{{ $companyEmail }}</a></li>
                        @endif
                        @if(!empty($companyAddress))
                        <li><span>{{ $companyAddress }}</span></li>
                        @endif
                    </ul>
                </div>

                {{-- Jam Operasional --}}
                <div>
                    <p class="footer-heading">Jam Operasional</p>
                    <ul class="footer-list">
                        <li><span>Senin – Jumat</span></li>
                        <li><span>09.00 – 17.00 WIB</span></li>
                        <li style="margin-top:10px;"><span>Sabtu</span></li>
                        <li><span>09.00 – 14.00 WIB</span></li>
                        <li style="margin-top:10px;"><span style="color:rgba(250,247,242,.3)">Minggu — Tutup</span></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} {{ $companyName ?? 'Mancal Store' }}</span>
                <span>
                    <span class="gold-dot"></span>
                    Dibuat dengan sepenuh hati
                    <span class="gold-dot"></span>
                </span>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });

        // Mobile menu
        const toggle = document.getElementById('nav-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        toggle.addEventListener('click', () => {
            const open = mobileMenu.style.display === 'block';
            mobileMenu.style.display = open ? 'none' : 'block';
        });
        // Close on link click
        mobileMenu.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => { mobileMenu.style.display = 'none'; });
        });

        // Reveal on scroll
        const reveals = document.querySelectorAll('.reveal');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) {
                    setTimeout(() => e.target.classList.add('visible'), i * 80);
                    observer.unobserve(e.target);
                }
            });
        }, { threshold: 0.1 });
        reveals.forEach(el => observer.observe(el));
    </script>
</body>
</html>