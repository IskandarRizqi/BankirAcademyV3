@php
    $loginUrl = Auth::check() ? \App\Support\AuthRedirector::pathFor(Auth::user()) : url('/authentikasi/login');
    $homeActive = request()->routeIs('frontend.home');
    $jobsActive = request()->routeIs('membernonanggota.loker.index', 'membernonanggota.loker.show');
    $informationActive = request()->routeIs('frontend.news.*', 'frontend.activities.*');
    $articlesActive = request()->routeIs('frontend.articles.*');
    $servicesActive = request()->routeIs('frontend.service.*');
    $talentActive = request()->routeIs('frontend.talent.*');
    $foundationsActive = request()->routeIs('frontend.foundation.*');
@endphp

<!-- CSS Perbaikan Layout Icon & Dropdown -->
<style>
    /* Sembunyikan SVG Sprite Sheet agar tidak merusak layout */
    .logo-symbol {
        display: none !important;
    }

    /* Penataan Flexbox pada Dropdown Link */
    .desktop-nav .drop-link {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 12px;
        text-decoration: none;
        color: inherit;
        border-radius: 8px;
        transition: background-color 0.2s ease;
    }

    .desktop-nav .drop-link:hover {
        background-color: #f4f5f7;
    }

    /* Penataan Icon agar Presisi dan Tidak Terdistorsi */
    .desktop-nav .drop-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        min-width: 36px;
        /* Mencegah icon mengecil jika teks panjang */
        border-radius: 8px;
        background-color: #f0f2f5;
        color: #5142c1;
        font-size: 16px;
        line-height: 1;
        flex-shrink: 0;
    }

    /* Penataan Konten Teks di Samping Icon */
    .desktop-nav .drop-link>span:not(.drop-icon) {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .desktop-nav .drop-link strong {
        display: block;
        font-size: 14px;
        color: #1a1a1a;
        line-height: 1.3;
    }

    .desktop-nav .drop-link span span {
        display: block;
        font-size: 12px;
        color: #666;
        line-height: 1.4;
    }

    .mobile-panel .mobile-main.active,
    .mobile-panel .mobile-sub a[aria-current="page"],
    .desktop-nav .drop-link[aria-current="page"] {
        background-color: var(--primary-light);
        color: var(--primary-dark);
    }

    .desktop-nav .drop-link[aria-current="page"] strong {
        color: var(--primary-dark);
    }
</style>

<!-- Logo SVG reusable (Disembunyikan dengan benar) -->
<svg class="logo-symbol">
    <symbol id="logo-ba" viewBox="0 0 64 64">
        <defs>
            <linearGradient id="logoGradient" x1="0" x2="1" y1="0" y2="1">
                <stop offset="0%" stop-color="#7668E5"></stop>
                <stop offset="100%" stop-color="#5142C1"></stop>
            </linearGradient>
        </defs>
        <rect fill="url(#logoGradient)" height="64" rx="17" width="64"></rect>
        <path
            d="M19 13h19c8 0 13 4 13 10 0 4-2 7-6 9 5 2 8 5 8 10 0 8-6 12-15 12H19V13zm10 8v8h8c3 0 5-1 5-4s-2-4-5-4h-8zm0 16v9h9c4 0 6-2 6-5s-2-4-6-4h-9z"
            fill="#fff"></path>
        <path d="M14 18h5v31h-5z" fill="#00B7A8"></path>
    </symbol>
</svg>

<header class="site-header" id="siteHeader">
    <div class="container header-inner">
        <a aria-label="Bankir Academy" class="brand" href="{{ route('frontend.home') }}">
            <img src="{{ asset('bankir-academy-icon.png') }}" alt="logo">
            <span class="brand-copy">
                <strong>Bankir Academy</strong>
                <small>Learning · Talent · Banking Solutions</small>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="desktop-nav">
            <a @class(['nav-link', 'active' => $homeActive]) href="{{ route('frontend.home') }}"
                @if ($homeActive) aria-current="page" @endif>Beranda</a>
            <a @class(['nav-link', 'active' => $jobsActive]) href="{{ route('membernonanggota.loker.index') }}"
                @if (request()->routeIs('membernonanggota.loker.index')) aria-current="page" @endif>Lowongan Kerja</a>
            <div class="nav-item">
                <a @class(['nav-link', 'active' => $informationActive]) href="{{ route('frontend.news.index') }}"
                    @if ($informationActive) aria-current="page" @endif>Informasi <span class="chevron">▼</span></a>
                <div class="dropdown">
                    <a class="drop-link" href="{{ route('frontend.news.index') }}"
                        @if (request()->routeIs('frontend.news.*')) aria-current="page" @endif>
                        <span class="drop-icon">▤</span>
                        <span><strong>Berita</strong><span>Kabar terbaru dan informasi pilihan Bankir Academy.</span></span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.activities.index') }}"
                        @if (request()->routeIs('frontend.activities.*')) aria-current="page" @endif>
                        <span class="drop-icon">◎</span>
                        <span><strong>Kegiatan</strong><span>Dokumentasi kegiatan dan aktivitas Bankir Academy.</span></span>
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a @class(['nav-link', 'active' => $servicesActive]) href="{{ route('frontend.home') }}#layanan">Layanan <span
                        class="chevron">▼</span></a>
                <div class="dropdown wide">
                    <a class="drop-link" href="{{ route('frontend.service.banking-solution') }}"
                        @if (request()->routeIs('frontend.service.banking-solution')) aria-current="page" @endif>
                        <span class="drop-icon">▦</span>
                        <span>
                            <strong>Banking Solution</strong>
                            <span>Solusi terapan untuk kebutuhan operasional dan pengembangan bank.</span>
                        </span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.service.capacity-building') }}"
                        @if (request()->routeIs('frontend.service.capacity-building')) aria-current="page" @endif>
                        <span class="drop-icon">↗</span>
                        <span>
                            <strong>Capacity Building</strong>
                            <span>Program peningkatan kompetensi berbasis kebutuhan organisasi.</span>
                        </span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.service.banking-talent') }}"
                        @if (request()->routeIs('frontend.service.banking-talent')) aria-current="page" @endif>
                        <span class="drop-icon">◇</span>
                        <span>
                            <strong>Banking Talent Solution</strong>
                            <span>Pengembangan dan pemetaan talenta sektor perbankan.</span>
                        </span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.service.lms') }}"
                        @if (request()->routeIs('frontend.service.lms')) aria-current="page" @endif>
                        <span class="drop-icon">▶</span>
                        <span>
                            <strong>Learning Management System</strong>
                            <span>Pembelajaran digital, asesmen, dan pelaporan terintegrasi.</span>
                        </span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.service.innovation') }}"
                        @if (request()->routeIs('frontend.service.innovation')) aria-current="page" @endif>
                        <span class="drop-icon">✦</span>
                        <span>
                            <strong>Inovasi Program</strong>
                            <span>Riset, analisis produk, automasi, dan pengembangan AI terapan.</span>
                        </span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.service.csr') }}"
                        @if (request()->routeIs('frontend.service.csr')) aria-current="page" @endif>
                        <span class="drop-icon">♡</span>
                        <span>
                            <strong>Program CSR</strong>
                            <span>Edukasi industri perbankan bagi pelajar dan calon bankir.</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a @class(['nav-link', 'active' => $talentActive]) href="{{ route('frontend.home') }}#talent-solutions">Talent Solutions
                    <span class="chevron">▼</span></a>
                <div class="dropdown">
                    <a class="drop-link" href="{{ route('frontend.talent.headhunting') }}"
                        @if (request()->routeIs('frontend.talent.headhunting')) aria-current="page" @endif>
                        <span class="drop-icon">⌕</span>
                        <span>
                            <strong>Headhunting</strong>
                            <span>Pencarian kandidat sesuai kriteria dan kebutuhan organisasi.</span>
                        </span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.talent.outsourcing') }}"
                        @if (request()->routeIs('frontend.talent.outsourcing')) aria-current="page" @endif>
                        <span class="drop-icon">◎</span>
                        <span>
                            <strong>Outsourcing</strong>
                            <span>Dukungan tenaga kerja berbasis ruang lingkup yang disepakati.</span>
                        </span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.talent.job-connect') }}"
                        @if (request()->routeIs('frontend.talent.job-connect')) aria-current="page" @endif>
                        <span class="drop-icon">⇄</span>
                        <span>
                            <strong>Job Connect</strong>
                            <span>Menghubungkan kandidat dan peluang kerja yang relevan.</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a @class(['nav-link', 'active' => $foundationsActive]) href="{{ route('frontend.home') }}#foundations">Foundations <span
                        class="chevron">▼</span></a>
                <div class="dropdown">
                    <a class="drop-link" href="{{ route('frontend.foundation.education') }}"
                        @if (request()->routeIs('frontend.foundation.education')) aria-current="page" @endif>
                        <span class="drop-icon">🎓</span>
                        <span>
                            <strong>Bakti Pendidikan</strong>
                            <span>Literasi, pengenalan karier, dan pembelajaran industri.</span>
                        </span>
                    </a>
                    <a class="drop-link" href="{{ route('frontend.foundation.umkm') }}"
                        @if (request()->routeIs('frontend.foundation.umkm')) aria-current="page" @endif>
                        <span class="drop-icon">⌂</span>
                        <span>
                            <strong>Bakti UMKM</strong>
                            <span>Penguatan kapasitas usaha dan literasi pengelolaan bisnis.</span>
                        </span>
                    </a>
                </div>
            </div>
        </nav>

        <div class="header-action">
            <a class="btn btn-outline btn-sm" href="{{ route('frontend.support.contact') }}">Konsultasi</a>
            <a href="{{ $loginUrl }}" class="btn btn-primary btn-sm">
                <span>Login</span>
            </a>

            <button aria-expanded="false" aria-label="Buka menu" class="menu-toggle" id="menuToggle" type="button">
                ☰
            </button>
        </div>
    </div>
</header>

<div class="mobile-panel" id="mobilePanel">
    <div class="mobile-group">
        <a @class(['mobile-main', 'active' => $homeActive]) href="{{ route('frontend.home') }}"
            @if ($homeActive) aria-current="page" @endif><span>Beranda</span></a>
    </div>
    <div class="mobile-group">
        <a @class(['mobile-main', 'active' => $articlesActive]) href="{{ route('frontend.articles.index') }}"
            @if (request()->routeIs('frontend.articles.index')) aria-current="page" @endif><span>Artikel</span></a>
    </div>
    <div class="mobile-group">
        <button @class(['mobile-main', 'active' => $informationActive]) type="button"
            aria-expanded="{{ $informationActive ? 'true' : 'false' }}">
            <span>Informasi</span><span aria-hidden="true">{{ $informationActive ? '−' : '＋' }}</span>
        </button>
        <div @class(['mobile-sub', 'open' => $informationActive])>
            <a href="{{ route('frontend.news.index') }}"
                @if (request()->routeIs('frontend.news.*')) aria-current="page" @endif>Berita</a>
            <a href="{{ route('frontend.activities.index') }}"
                @if (request()->routeIs('frontend.activities.*')) aria-current="page" @endif>Kegiatan</a>
        </div>
    </div>
    <div class="mobile-group">
        <a @class(['mobile-main', 'active' => $jobsActive]) href="{{ route('membernonanggota.loker.index') }}"
            @if (request()->routeIs('membernonanggota.loker.index')) aria-current="page" @endif><span>Lowongan Kerja</span></a>
    </div>
    <div class="mobile-group">
        <button @class(['mobile-main', 'active' => $servicesActive]) type="button"
            aria-expanded="{{ $servicesActive ? 'true' : 'false' }}">
            <span>Layanan</span><span aria-hidden="true">{{ $servicesActive ? '−' : '＋' }}</span>
        </button>
        <div @class(['mobile-sub', 'open' => $servicesActive])>
            <a href="{{ route('frontend.service.banking-solution') }}"
                @if (request()->routeIs('frontend.service.banking-solution')) aria-current="page" @endif>Banking Solution</a>
            <a href="{{ route('frontend.service.capacity-building') }}"
                @if (request()->routeIs('frontend.service.capacity-building')) aria-current="page" @endif>Capacity Building</a>
            <a href="{{ route('frontend.service.banking-talent') }}"
                @if (request()->routeIs('frontend.service.banking-talent')) aria-current="page" @endif>Banking Talent Solution</a>
            <a href="{{ route('frontend.service.lms') }}"
                @if (request()->routeIs('frontend.service.lms')) aria-current="page" @endif>LMS</a>
            <a href="{{ route('frontend.service.innovation') }}"
                @if (request()->routeIs('frontend.service.innovation')) aria-current="page" @endif>Inovasi Program</a>
            <a href="{{ route('frontend.service.csr') }}"
                @if (request()->routeIs('frontend.service.csr')) aria-current="page" @endif>Program CSR</a>
        </div>
    </div>
    <div class="mobile-group">
        <button @class(['mobile-main', 'active' => $talentActive]) type="button" aria-expanded="{{ $talentActive ? 'true' : 'false' }}">
            <span>Talent Solutions</span><span aria-hidden="true">{{ $talentActive ? '−' : '＋' }}</span>
        </button>
        <div @class(['mobile-sub', 'open' => $talentActive])>
            <a href="{{ route('frontend.talent.headhunting') }}"
                @if (request()->routeIs('frontend.talent.headhunting')) aria-current="page" @endif>Headhunting</a>
            <a href="{{ route('frontend.talent.outsourcing') }}"
                @if (request()->routeIs('frontend.talent.outsourcing')) aria-current="page" @endif>Outsourcing</a>
            <a href="{{ route('frontend.talent.job-connect') }}"
                @if (request()->routeIs('frontend.talent.job-connect')) aria-current="page" @endif>Job Connect</a>
        </div>
    </div>
    <div class="mobile-group">
        <button @class(['mobile-main', 'active' => $foundationsActive]) type="button"
            aria-expanded="{{ $foundationsActive ? 'true' : 'false' }}">
            <span>Foundations</span><span aria-hidden="true">{{ $foundationsActive ? '−' : '＋' }}</span>
        </button>
        <div @class(['mobile-sub', 'open' => $foundationsActive])>
            <a href="{{ route('frontend.foundation.education') }}"
                @if (request()->routeIs('frontend.foundation.education')) aria-current="page" @endif>Bakti Pendidikan</a>
            <a href="{{ route('frontend.foundation.umkm') }}"
                @if (request()->routeIs('frontend.foundation.umkm')) aria-current="page" @endif>Bakti UMKM</a>
        </div>
    </div>

    <a href="{{ $loginUrl }}" class="btn btn-primary mobile-login">
        <span>Login</span>
    </a>
</div>
