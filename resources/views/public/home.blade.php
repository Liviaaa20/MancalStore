@extends('public.layouts.app')

@section('title', ($companyName ?? 'Mancal Store') . ' — Bordir & Konveksi Premium')

@section('content')
<style>
    :root {
        --cream: #FAF7F2;
        --ink: #1A1714;
        --gold: #B8924A;
        --gold-light: #D4AA6A;
        --muted: #8A8279;
        --border: #E8E2D9;
        --section-gap: 120px;
    }

    /* ── HERO ── */
    .hero {
        min-height: 92vh;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 80px 32px 60px;
        gap: 64px;
    }
    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: .72rem;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 500;
        margin-bottom: 24px;
    }
    .hero-eyebrow::before {
        content: '';
        display: block;
        width: 32px; height: 1px;
        background: var(--gold);
    }
    .hero-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(3rem, 5vw, 5rem);
        font-weight: 600;
        line-height: 1.08;
        color: var(--ink);
        margin-bottom: 24px;
    }
    .hero-title em {
        font-style: italic;
        color: var(--gold);
    }
    .hero-desc {
        font-size: 1rem;
        line-height: 1.75;
        color: var(--muted);
        max-width: 420px;
        margin-bottom: 40px;
    }
    .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--ink);
        color: var(--cream);
        padding: 14px 28px;
        border-radius: 2px;
        font-size: .82rem;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-weight: 500;
        text-decoration: none;
        transition: background .25s, transform .2s;
    }
    .btn-primary:hover { background: var(--gold); transform: translateY(-2px); }
    .btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid var(--border);
        color: var(--ink);
        padding: 14px 28px;
        border-radius: 2px;
        font-size: .82rem;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-weight: 500;
        text-decoration: none;
        transition: border-color .25s, background .25s;
    }
    .btn-outline:hover { border-color: var(--ink); background: var(--ink); color: var(--cream); }

    .hero-stats {
        display: flex;
        gap: 32px;
        margin-top: 48px;
        padding-top: 32px;
        border-top: 1px solid var(--border);
    }
    .hero-stat-num {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        font-weight: 600;
        color: var(--ink);
        line-height: 1;
    }
    .hero-stat-label {
        font-size: .75rem;
        color: var(--muted);
        margin-top: 4px;
        letter-spacing: .04em;
    }

    .hero-visual {
        position: relative;
        height: 520px;
    }
    .hero-img-main {
        position: absolute;
        right: 0; top: 0;
        width: 85%;
        height: 420px;
        object-fit: cover;
        border-radius: 2px;
    }
    .hero-img-accent {
        position: absolute;
        left: 0; bottom: 0;
        width: 52%;
        height: 240px;
        object-fit: cover;
        border-radius: 2px;
        border: 6px solid var(--cream);
    }
    .hero-badge {
        position: absolute;
        right: 20px; bottom: 60px;
        background: var(--gold);
        color: white;
        padding: 16px 20px;
        border-radius: 2px;
        text-align: center;
        font-size: .75rem;
        letter-spacing: .06em;
    }
    .hero-badge strong {
        display: block;
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.6rem;
        line-height: 1;
        margin-bottom: 2px;
    }
    /* Fallback jika tidak ada gambar */
    .hero-visual-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f0ebe3 0%, #e8ddd0 100%);
        border-radius: 2px;
        overflow: hidden;
        position: relative;
    }
    .hero-pattern {
        position: absolute; inset: 0;
        background-image: radial-gradient(circle, var(--border) 1px, transparent 1px);
        background-size: 24px 24px;
        opacity: .5;
    }
    .hero-placeholder-text {
        font-family: 'Cormorant Garamond', serif;
        font-size: 5rem;
        color: rgba(184,146,74,.25);
        font-weight: 600;
        position: relative;
        z-index: 1;
    }

    /* ── SECTION LABEL ── */
    .section-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: .7rem;
        letter-spacing: .2em;
        text-transform: uppercase;
        color: var(--gold);
        font-weight: 500;
        margin-bottom: 16px;
    }
    .section-label::before {
        content: '';
        display: block;
        width: 24px; height: 1px;
        background: var(--gold);
    }
    .section-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2rem, 3.5vw, 3rem);
        font-weight: 600;
        color: var(--ink);
        line-height: 1.15;
    }
    .section-title em { font-style: italic; color: var(--gold); }

    /* ── LAYANAN ── */
    #layanan {
        background: var(--ink);
        padding: var(--section-gap) 0;
    }
    .layanan-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 32px;
    }
    .layanan-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 56px;
    }
    .layanan-header .section-label { color: var(--gold-light); }
    .layanan-header .section-label::before { background: var(--gold-light); }
    .layanan-header .section-title { color: var(--cream); }
    .layanan-desc {
        max-width: 320px;
        font-size: .9rem;
        color: rgba(250,247,242,.45);
        line-height: 1.7;
        text-align: right;
    }
    .layanan-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1px;
        background: rgba(255,255,255,.07);
        border: 1px solid rgba(255,255,255,.07);
    }
    .layanan-card {
        background: var(--ink);
        padding: 40px 32px;
        transition: background .3s;
        text-decoration: none;
    }
    .layanan-card:hover { background: rgba(184,146,74,.12); }
    .layanan-num {
        font-family: 'Cormorant Garamond', serif;
        font-size: 3rem;
        color: rgba(184,146,74,.2);
        line-height: 1;
        margin-bottom: 20px;
        font-weight: 600;
    }
    .layanan-icon {
        font-size: 1.8rem;
        margin-bottom: 16px;
        display: block;
    }
    .layanan-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 1px;
        margin-bottom: 20px;
        opacity: .8;
        transition: opacity .3s;
    }
    .layanan-card:hover .layanan-img { opacity: 1; }
    .layanan-name {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.4rem;
        color: var(--cream);
        font-weight: 600;
        margin-bottom: 10px;
    }
    .layanan-text {
        font-size: .83rem;
        color: rgba(250,247,242,.45);
        line-height: 1.65;
    }

    /* ── PORTFOLIO ── */
    #portfolio {
        padding: var(--section-gap) 0;
        background: var(--cream);
    }
    .portfolio-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 32px;
    }
    .portfolio-header {
        text-align: center;
        margin-bottom: 56px;
    }
    .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        grid-template-rows: auto auto;
        gap: 12px;
    }
    .port-item {
        overflow: hidden;
        border-radius: 2px;
        position: relative;
        cursor: pointer;
    }
    .port-item:nth-child(1) { grid-column: span 7; grid-row: span 1; }
    .port-item:nth-child(2) { grid-column: span 5; grid-row: span 1; }
    .port-item:nth-child(3) { grid-column: span 4; grid-row: span 1; }
    .port-item:nth-child(4) { grid-column: span 4; grid-row: span 1; }
    .port-item:nth-child(5) { grid-column: span 4; grid-row: span 1; }
    .port-item:nth-child(6) { grid-column: span 12; grid-row: span 1; }
    .port-img {
        width: 100%;
        height: 100%;
        min-height: 220px;
        object-fit: cover;
        display: block;
        transition: transform .5s ease;
    }
    .port-item:hover .port-img { transform: scale(1.04); }
    .port-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(26,23,20,.8) 0%, transparent 60%);
        opacity: 0;
        transition: opacity .3s;
        display: flex;
        align-items: flex-end;
        padding: 20px;
    }
    .port-item:hover .port-overlay { opacity: 1; }
    .port-info { }
    .port-cat {
        font-size: .65rem;
        letter-spacing: .15em;
        text-transform: uppercase;
        color: var(--gold-light);
        display: block;
        margin-bottom: 4px;
    }
    .port-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.2rem;
        color: white;
        font-weight: 600;
    }
    /* Placeholder jika tidak ada gambar */
    .port-placeholder {
        width: 100%;
        min-height: 220px;
        background: linear-gradient(135deg, #ede8e0, #ddd6cb);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.1rem;
        color: var(--muted);
    }

    /* ── TENTANG ── */
    #tentang {
        background: #F5F1EB;
        padding: var(--section-gap) 0;
    }
    .tentang-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 32px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 80px;
        align-items: center;
    }
    .tentang-visual {
        position: relative;
    }
    .tentang-img {
        width: 100%;
        height: 460px;
        object-fit: cover;
        border-radius: 2px;
        display: block;
    }
    .tentang-placeholder {
        width: 100%;
        height: 460px;
        background: linear-gradient(135deg, #e0d9cf, #cfc7ba);
        border-radius: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        color: var(--muted);
    }
    .tentang-frame {
        position: absolute;
        top: -16px; left: -16px;
        right: 16px; bottom: 16px;
        border: 1px solid var(--gold);
        border-radius: 2px;
        z-index: -1;
        opacity: .4;
    }
    .tentang-text .section-label { margin-bottom: 12px; }
    .tentang-text .section-title { margin-bottom: 20px; }
    .tentang-desc {
        font-size: .95rem;
        line-height: 1.8;
        color: var(--muted);
        margin-bottom: 32px;
    }
    .tentang-values {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .tentang-value {
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 2px;
        background: white;
    }
    .tentang-value-icon { font-size: 1.4rem; margin-bottom: 8px; display: block; }
    .tentang-value-name {
        font-size: .8rem;
        font-weight: 500;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--ink);
        display: block;
        margin-bottom: 4px;
    }
    .tentang-value-text { font-size: .8rem; color: var(--muted); line-height: 1.5; }

    /* ── TESTIMONI ── */
    #testimoni {
        padding: var(--section-gap) 0;
        background: var(--cream);
        overflow: hidden;
    }
    .testimoni-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 32px;
    }
    .testimoni-header {
        text-align: center;
        margin-bottom: 56px;
    }
    .testimoni-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 24px;
    }
    .testi-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 2px;
        padding: 32px;
        position: relative;
        transition: box-shadow .3s, transform .3s;
    }
    .testi-card:hover {
        box-shadow: 0 12px 40px rgba(26,23,20,.08);
        transform: translateY(-4px);
    }
    .testi-quote {
        font-family: 'Cormorant Garamond', serif;
        font-size: 4rem;
        color: var(--gold);
        line-height: .8;
        margin-bottom: 8px;
        opacity: .4;
    }
    .testi-text {
        font-size: .9rem;
        line-height: 1.75;
        color: var(--muted);
        font-style: italic;
        margin-bottom: 24px;
    }
    .testi-stars {
        display: flex;
        gap: 3px;
        margin-bottom: 16px;
    }
    .testi-star { color: var(--gold); font-size: .9rem; }
    .testi-star.empty { color: var(--border); }
    .testi-author {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 16px;
        border-top: 1px solid var(--border);
    }
    .testi-avatar {
        width: 38px; height: 38px;
        background: linear-gradient(135deg, var(--gold), var(--gold-light));
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-family: 'Cormorant Garamond', serif;
        font-size: 1rem;
        color: white;
        font-weight: 600;
        flex-shrink: 0;
    }
    .testi-name {
        font-size: .85rem;
        font-weight: 500;
        color: var(--ink);
    }

    /* ── BLOG ── */
    #blog {
        background: var(--ink);
        padding: var(--section-gap) 0;
    }
    .blog-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 32px;
    }
    .blog-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 48px;
    }
    .blog-header .section-label { color: var(--gold-light); }
    .blog-header .section-label::before { background: var(--gold-light); }
    .blog-header .section-title { color: var(--cream); }
    .blog-all {
        font-size: .78rem;
        letter-spacing: .1em;
        text-transform: uppercase;
        color: rgba(250,247,242,.4);
        text-decoration: none;
        border-bottom: 1px solid rgba(250,247,242,.15);
        padding-bottom: 2px;
        transition: color .2s, border-color .2s;
    }
    .blog-all:hover { color: var(--gold-light); border-color: var(--gold-light); }
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    .blog-card {
        background: rgba(255,255,255,.04);
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 2px;
        overflow: hidden;
        transition: background .3s, transform .3s;
        text-decoration: none;
        display: block;
    }
    .blog-card:hover { background: rgba(184,146,74,.08); transform: translateY(-4px); }
    .blog-img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        display: block;
        opacity: .75;
        transition: opacity .3s;
    }
    .blog-card:hover .blog-img { opacity: .9; }
    .blog-img-placeholder {
        width: 100%;
        height: 180px;
        background: rgba(255,255,255,.05);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
    }
    .blog-body { padding: 24px; }
    .blog-date {
        font-size: .7rem;
        letter-spacing: .1em;
        color: rgba(250,247,242,.3);
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
    }
    .blog-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.2rem;
        color: var(--cream);
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 10px;
    }
    .blog-excerpt {
        font-size: .82rem;
        color: rgba(250,247,242,.4);
        line-height: 1.65;
    }

    /* ── CTA ── */
    #cta {
        padding: var(--section-gap) 0;
        background: var(--cream);
        text-align: center;
    }
    .cta-inner {
        max-width: 680px;
        margin: 0 auto;
        padding: 0 32px;
    }
    .cta-inner .section-label { justify-content: center; }
    .cta-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(2.4rem, 4vw, 3.8rem);
        font-weight: 600;
        color: var(--ink);
        line-height: 1.1;
        margin-bottom: 20px;
    }
    .cta-title em { font-style: italic; color: var(--gold); }
    .cta-desc {
        font-size: .95rem;
        color: var(--muted);
        line-height: 1.7;
        margin-bottom: 40px;
    }
    .cta-actions {
        display: flex;
        gap: 14px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .btn-wa {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #25D366;
        color: white;
        padding: 14px 28px;
        border-radius: 2px;
        font-size: .82rem;
        letter-spacing: .06em;
        text-transform: uppercase;
        font-weight: 500;
        text-decoration: none;
        transition: background .25s, transform .2s;
    }
    .btn-wa:hover { background: #1ebe5a; transform: translateY(-2px); }

    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
        .hero { grid-template-columns: 1fr; min-height: auto; padding: 40px 20px 60px; gap: 40px; }
        .hero-visual { height: 320px; }
        .hero-img-main { width: 100%; height: 320px; }
        .hero-img-accent { display: none; }
        .tentang-inner { grid-template-columns: 1fr; gap: 48px; }
        .layanan-grid { grid-template-columns: 1fr; }
        .portfolio-grid { grid-template-columns: 1fr 1fr; }
        .port-item { grid-column: span 1 !important; grid-row: span 1 !important; }
        .blog-grid { grid-template-columns: 1fr; }
        .layanan-header { flex-direction: column; align-items: flex-start; gap: 12px; }
        .layanan-desc { text-align: left; }
        .blog-header { flex-direction: column; align-items: flex-start; gap: 12px; }
        .tentang-visual { display: none; }
    }
    @media (max-width: 600px) {
        :root { --section-gap: 72px; }
        .hero-stats { gap: 20px; flex-wrap: wrap; }
        .portfolio-grid { grid-template-columns: 1fr; }
        .tentang-values { grid-template-columns: 1fr; }
        .layanan-inner, .portfolio-inner, .testimoni-inner,
        .blog-inner, .tentang-inner { padding: 0 20px; }
    }
</style>

{{-- ═══════════════════════════════════════════════ HERO ═══ --}}
<section>
    <div class="hero">
        <div class="hero-content reveal">
            <div class="hero-eyebrow">Mancal Store</div>
            <h1 class="hero-title">
                Kualitas Terbaik<br>untuk Karya<br><em>Terbaik Anda</em>
            </h1>
            <p class="hero-desc">
                {{ $companyDescription ?? 'Spesialis bordir komputer dan konveksi pakaian. Kami menghadirkan hasil yang presisi, rapi, dan tepat waktu untuk setiap pesanan Anda.' }}
            </p>
            <div class="hero-actions">
                <a href="#kontak" class="btn-primary">Pesan Sekarang</a>
                <a href="#portfolio" class="btn-outline">Lihat Portfolio</a>
            </div>
        </div>

        <div class="hero-visual reveal" style="transition-delay:.15s">
            {{-- Ganti dengan gambar nyata saat tersedia --}}
            <img src="{{ asset('images/logomancal4.png') }}" class="hero-img-main" alt="Mancal Store">
            <!-- <img src="{{ asset('images/logomancal2.png') }}" class="hero-img-accent" alt="Produk"> -->
    
            <div class="hero-badge">
                <strong>★ 5.0</strong>
                Rating Pelanggan
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════ LAYANAN ═══ --}}
@if($services->count() > 0)
<section id="layanan">
    <div class="layanan-inner">
        <div class="layanan-header reveal">
            <div>
                <div class="section-label">Layanan Kami</div>
                <h2 class="section-title" style="color:var(--cream)">
                    Apa yang Bisa<br><em>Kami Kerjakan</em>
                </h2>
            </div>
            <p class="layanan-desc">
                Setiap layanan dikerjakan dengan standar tinggi dan penuh dedikasi untuk hasil terbaik.
            </p>
        </div>

        <div class="layanan-grid reveal" style="transition-delay:.1s">
            @foreach($services->take(6) as $i => $service)
            <div class="layanan-card">
                @if($service->image_path)
                    <img src="{{ asset('storage/' . $service->image_path) }}"
                         alt="{{ $service->title }}" class="layanan-img">
                @else
                    <span class="layanan-num">0{{ $i + 1 }}</span>
                    @if($service->icon)
                        <span class="layanan-icon">{{ $service->icon }}</span>
                    @endif
                @endif
                <div class="layanan-name">{{ $service->title }}</div>
                <p class="layanan-text">{{ $service->description }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════ PORTFOLIO ═══ --}}
@if($portfolios->count() > 0)
<section id="portfolio">
    <div class="portfolio-inner">
        <div class="portfolio-header reveal">
            <div class="section-label">Portfolio</div>
            <h2 class="section-title">Hasil Karya <em>Terbaik Kami</em></h2>
        </div>

        <div class="portfolio-grid reveal" style="transition-delay:.1s">
            @foreach($portfolios->take(6) as $portfolio)
            <div class="port-item">
                @if($portfolio->image_path)
                    <img src="{{ asset('storage/' . $portfolio->image_path) }}"
                         alt="{{ $portfolio->title }}" class="port-img">
                @else
                    <div class="port-placeholder">{{ $portfolio->title }}</div>
                @endif
                <div class="port-overlay">
                    <div class="port-info">
                        <span class="port-cat">{{ $portfolio->category }}</span>
                        <div class="port-title">{{ $portfolio->title }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════ TENTANG ═══ --}}
<section id="tentang">
    <div class="tentang-inner">
        <div class="tentang-visual reveal">
            <div class="tentang-frame"></div>
            <img src="{{ asset('images/tentang.jpeg') }}" class="tentang-img" alt="Tentang Mancal Store">
        </div>
        <div class="tentang-text reveal" style="transition-delay:.15s">
            <div class="section-label">Tentang Kami</div>
            <h2 class="section-title">
                Pengalaman &amp;<br><em>Kepercayaan</em>
            </h2>
            <p class="tentang-desc">
                Mancal Store berdiri dengan komitmen menghadirkan hasil bordir dan konveksi berkualitas tinggi. Setiap produk dikerjakan dengan teliti oleh tim berpengalaman menggunakan mesin modern.
            </p>
            <div class="tentang-values">
                <div class="tentang-value">
                    <span class="tentang-value-icon">🎯</span>
                    <span class="tentang-value-name">Presisi</span>
                    <span class="tentang-value-text">Setiap detail dikerjakan dengan teliti dan cermat</span>
                </div>
                <div class="tentang-value">
                    <span class="tentang-value-icon">⏱</span>
                    <span class="tentang-value-name">Tepat Waktu</span>
                    <span class="tentang-value-text">Komitmen penuh terhadap deadline Anda</span>
                </div>
                <div class="tentang-value">
                    <span class="tentang-value-icon">🏆</span>
                    <span class="tentang-value-name">Kualitas</span>
                    <span class="tentang-value-text">Bahan pilihan dengan hasil yang tahan lama</span>
                </div>
                <div class="tentang-value">
                    <span class="tentang-value-icon">💬</span>
                    <span class="tentang-value-name">Responsif</span>
                    <span class="tentang-value-text">Siap konsultasi dan diskusi kapan saja</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════ TESTIMONI ═══ --}}
@if($testimonials->count() > 0)
<section id="testimoni">
    <div class="testimoni-inner">
        <div class="testimoni-header reveal">
            <div class="section-label">Testimoni</div>
            <h2 class="section-title">Kata <em>Pelanggan Kami</em></h2>
        </div>
        <div class="testimoni-grid">
            @foreach($testimonials as $t)
            <div class="testi-card reveal">
                <div class="testi-quote">"</div>
                <p class="testi-text">{{ $t->content }}</p>
                <div class="testi-stars">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="testi-star {{ $i <= $t->rating ? '' : 'empty' }}">★</span>
                    @endfor
                </div>
                <div class="testi-author">
                    <div class="testi-avatar">{{ strtoupper(substr($t->customer_name, 0, 1)) }}</div>
                    <div class="testi-name">{{ $t->customer_name }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════ BLOG ═══ --}}
@if($articles->count() > 0)
<section id="blog">
    <div class="blog-inner">
        <div class="blog-header reveal">
            <div>
                <div class="section-label" style="color:var(--gold-light)">
                    <span style="display:inline-block;width:24px;height:1px;background:var(--gold-light);margin-right:10px;"></span>
                    Blog & Tips
                </div>
                <h2 class="section-title" style="color:var(--cream)">Artikel <em>Terbaru</em></h2>
            </div>
            <a href="#" class="blog-all">Lihat Semua →</a>
        </div>
        <div class="blog-grid">
            @foreach($articles->take(3) as $article)
            <a href="#" class="blog-card reveal">
                @if($article->image_path)
                    <img src="{{ asset('storage/' . $article->image_path) }}"
                         alt="{{ $article->title }}" class="blog-img">
                @else
                    <div class="blog-img-placeholder">📝</div>
                @endif
                <div class="blog-body">
                    <span class="blog-date">
                        {{ $article->published_at?->format('d M Y') ?? '' }}
                    </span>
                    <div class="blog-title">{{ $article->title }}</div>
                    <p class="blog-excerpt">{{ Str::limit($article->excerpt, 100) }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════ CTA ═══ --}}
<section id="cta">
    <div class="cta-inner">
        <div class="section-label reveal">Hubungi Kami</div>
        <h2 class="cta-title reveal" style="transition-delay:.1s">
            Siap Wujudkan<br>Pesanan <em>Anda?</em>
        </h2>
        <p class="cta-desc reveal" style="transition-delay:.15s">
            Konsultasikan kebutuhan bordir dan konveksi Anda bersama kami. Respon cepat, penawaran terbaik.
        </p>
        <div class="cta-actions reveal" style="transition-delay:.2s">
            @php
                $waNumber = preg_replace('/[^0-9]/', '', $companyPhone ?? '');
                $waMsg = urlencode('Halo Mancal Store, saya ingin konsultasi pesanan');
            @endphp
            @if($waNumber)
            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}" target="_blank" class="btn-wa">
                💬 Chat WhatsApp
            </a>
            @endif
            @if(!empty($companyEmail))
            <a href="mailto:{{ $companyEmail }}" class="btn-outline">
                📧 Kirim Email
            </a>
            @endif
        </div>
    </div>
</section>

@endsection