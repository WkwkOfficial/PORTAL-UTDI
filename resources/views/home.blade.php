<!DOCTYPE html>
<html class="dark scroll-smooth" lang="id">
<head>
  @include('partials.vibrant-head', [
    'title' => 'Portal Layanan Mahasiswa UTDI',
    'description' => 'Portal terpadu layanan mahasiswa Universitas Teknologi Digital Indonesia (UTDI): Akademik, Perpustakaan, dan UPT Lab & Sertifikasi.',
  ])

  <style>
    mark.search-highlight {
      background-color: #FEF08A;
      color: #0b1326;
      padding: 0 3px;
      border-radius: 4px;
      font-weight: 700;
    }

    @keyframes fadeSlideUp {
      from {
        opacity: 0;
        transform: translateY(8px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-card-in {
      animation: fadeSlideUp 0.24s ease-out both;
    }

    .card-flash-ring {
      box-shadow: 0 0 0 3px rgba(255, 185, 95, 0.85), 0 18px 42px rgba(255, 185, 95, 0.22);
    }
  </style>
</head>
<body class="min-h-screen bg-surface font-sans text-on-surface antialiased selection:bg-tertiary selection:text-on-tertiary flex flex-col">

  <!-- Fixed Glassmorphism Top Navbar (Vibrant Edition) -->
  <header class="fixed top-0 left-0 right-0 z-50 border-b border-outline-variant/20 bg-surface/90 backdrop-blur-xl shadow-[0_1px_12px_rgba(0,0,0,0.35)]">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
      <!-- Brand Identity -->
      <a href="#top" data-nav-key="beranda" class="group flex shrink-0 items-center gap-2.5 py-1 transition-opacity hover:opacity-95" aria-label="Beranda Portal UTDI">
        @include('partials.utdi-brand', [
          'logoClass' => 'h-10 w-10 sm:h-11 sm:w-11',
          'logoExtraClass' => 'transition-transform group-hover:scale-105',
          'wordmarkClass' => 'h-6 sm:h-7',
        ])
      </a>

      <!-- Center Capsule Nav -->
      <nav id="desktopPrimaryNav" class="hidden items-center gap-0.5 rounded-full border border-outline-variant/20 bg-surface-container-low p-1.5 lg:flex xl:gap-1" aria-label="Navigasi Utama">
        <a href="#top" data-nav-key="beranda" class="nav-pill rounded-full bg-primary px-3 py-1.5 text-xs font-bold text-on-primary transition-all xl:px-4 xl:text-sm">Beranda</a>
        @if ($announcements->isNotEmpty())
          <a href="#papan-pengumuman" data-nav-key="pengumuman" class="nav-pill rounded-full px-3 py-1.5 text-xs font-semibold text-on-surface-variant transition-all hover:bg-surface-container-high hover:text-on-surface xl:px-4 xl:text-sm">Pengumuman</a>
        @endif
        <a href="#layanan-populer" data-nav-key="pintasan" class="nav-pill rounded-full px-3 py-1.5 text-xs font-semibold text-on-surface-variant transition-all hover:bg-surface-container-high hover:text-on-surface xl:px-4 xl:text-sm">Pintasan</a>
        <a href="#layanan" data-nav-key="direktori" class="nav-pill rounded-full px-3 py-1.5 text-xs font-semibold text-on-surface-variant transition-all hover:bg-surface-container-high hover:text-on-surface xl:px-4 xl:text-sm">Direktori</a>
        <button type="button" id="navToeflShortcut" data-nav-key="toefl" class="nav-pill inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-semibold text-tertiary transition-all hover:bg-tertiary/15 hover:text-tertiary-fixed xl:gap-2 xl:px-4 xl:text-sm">
          <span class="nav-toefl-dot h-2 w-2 rounded-full bg-tertiary"></span>
          TOEFL &amp; Sertifikasi
        </button>
        <a href="#kontak-resmi" data-nav-key="kontak" class="nav-pill rounded-full px-3 py-1.5 text-xs font-semibold text-on-surface-variant transition-all hover:bg-surface-container-high hover:text-on-surface xl:px-4 xl:text-sm">Kontak Resmi</a>
      </nav>

      <!-- Right Actions -->
      <div class="flex shrink-0 items-center gap-2">
        <button
          type="button"
          id="focusSearchBtn"
          class="inline-flex items-center gap-2 rounded-full border border-outline-variant/25 bg-surface-container-low px-3.5 py-2 text-xs font-semibold text-on-surface-variant transition hover:border-primary/40 hover:bg-surface-container-high hover:text-on-surface sm:text-sm"
          title="Cari layanan (tekan /)"
        >
          <span class="material-symbols-outlined text-[18px] text-tertiary">search</span>
          <span class="hidden sm:inline">Cari</span>
          <kbd class="hidden rounded-md bg-surface-container-highest px-1.5 py-0.5 font-mono text-[10px] font-bold text-primary sm:inline-block">/</kbd>
        </button>

        @auth
          <a
            href="{{ route('admin.services.index') }}"
            class="inline-flex items-center gap-1.5 rounded-full bg-tertiary px-4 py-2 text-xs font-bold text-on-tertiary shadow-[0_2px_14px_rgba(255,185,95,0.25)] transition-all hover:bg-tertiary-fixed hover:text-on-tertiary-fixed sm:text-sm"
          >
            <span class="material-symbols-outlined text-[17px]">dashboard</span>
            <span>Dashboard Admin</span>
          </a>
        @else
          <a
            href="{{ route('login') }}"
            class="inline-flex items-center gap-1.5 rounded-full bg-tertiary px-4 py-2 text-xs font-bold text-on-tertiary shadow-[0_2px_14px_rgba(255,185,95,0.25)] transition-all hover:bg-tertiary-fixed hover:text-on-tertiary-fixed sm:text-sm"
          >
            <span class="material-symbols-outlined text-[17px]">lock</span>
            <span>Login Admin</span>
          </a>
        @endauth
      </div>
    </div>
  </header>

  <main class="w-full flex-1 pt-20">
    <!-- 1. PAPAN PENGUMUMAN AKTIF (Hanya tampil jika ada pengumuman aktif di DB) -->
    @if ($announcements->isNotEmpty())
      @php
        $latestAnnouncement = $announcements->first();
      @endphp
      <section class="w-full border-b border-outline-variant/20 bg-surface-container-low px-4 py-3.5 sm:px-8" id="papan-pengumuman">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-3 md:flex-row md:items-center">
          <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-tertiary px-3 py-1 text-xs font-bold uppercase tracking-wider text-on-tertiary shadow-sm">
              <span class="material-symbols-outlined animate-pulse text-[16px]">campaign</span>
              Pengumuman
            </span>
            <p class="text-sm font-medium text-on-surface">
              <strong class="font-bold text-white">{{ $latestAnnouncement->title }}</strong>
              @if ($latestAnnouncement->content)
                <span class="text-on-surface-variant"> — {{ $latestAnnouncement->content }}</span>
              @endif
            </p>
            @if ($latestAnnouncement->published_at)
              <span class="rounded-full bg-surface-container-high px-2.5 py-0.5 text-xs font-semibold text-primary">
                {{ $latestAnnouncement->published_at->format('d M Y') }}
              </span>
            @endif
            @if ($announcements->count() > 1)
              <span class="rounded-full bg-secondary-container/40 px-2.5 py-0.5 text-xs font-semibold text-secondary">
                +{{ $announcements->count() - 1 }} info lainnya
              </span>
            @endif
          </div>
          <div class="flex shrink-0 items-center gap-3 self-end md:self-center">
            <a href="#layanan" class="inline-flex items-center gap-1 text-xs font-semibold text-tertiary underline transition-colors hover:text-tertiary-fixed">
              Lihat Layanan
              <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>
            <button
              type="button"
              onclick="document.getElementById('papan-pengumuman').style.display='none'"
              class="rounded-full p-1 text-on-surface-variant transition-colors hover:bg-surface-container-high hover:text-on-surface"
              title="Tutup Pengumuman"
              aria-label="Tutup Pengumuman"
            >
              <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
          </div>
        </div>
      </section>
    @endif

    <!-- 2. HERO SECTION (Vibrant Edition + Capsule Search Bar) -->
    <section id="top" class="relative w-full overflow-hidden px-4 pb-12 pt-10 sm:px-8 sm:pt-14 lg:pb-16 lg:pt-16">
      <div class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-primary/10 blur-3xl"></div>
      <div class="pointer-events-none absolute -right-24 top-1/4 h-[420px] w-[420px] rounded-full bg-tertiary/10 blur-3xl"></div>

      <div class="relative z-10 mx-auto flex max-w-7xl flex-col items-center text-center">
        <!-- Headline -->
        <h1 class="max-w-4xl font-display text-3xl font-extrabold leading-tight tracking-tight text-on-surface sm:text-5xl lg:text-[52px]">
          Pusat Tautan &amp; Layanan Mahasiswa Dalam
          <span class="italic text-tertiary">Satu Pintu</span>.
        </h1>

        <p class="mt-5 mb-9 max-w-2xl text-sm leading-relaxed text-on-surface-variant sm:text-base lg:text-lg">
          Akses cepat seluruh tautan resmi akademik, jadwal kuliah &amp; praktikum, perpustakaan &amp; unggah laporan, hingga layanan UPT Lab &amp; sertifikasi UTDI.
        </p>

        <!-- Capsule Search Bar -->
        <div class="flex w-full max-w-3xl flex-col items-center gap-2 rounded-3xl border border-outline-variant/25 bg-surface-container-high/90 p-2.5 shadow-vibrant-glow backdrop-blur-xl transition-all focus-within:border-tertiary/60 focus-within:ring-2 focus-within:ring-tertiary/50 sm:flex-row sm:rounded-full sm:p-3">
          <div class="flex w-full items-center gap-3 px-3 sm:px-4">
            <span class="material-symbols-outlined text-[24px] text-tertiary">search</span>
            <input
              type="search"
              id="searchInput"
              autocomplete="off"
              placeholder="Cari layanan instan... misal: Jadwal, TOEFL, PKL, Yudisium, PDDikti, Eprints, Cuti"
              aria-label="Cari layanan mahasiswa UTDI"
              class="w-full bg-transparent text-sm text-on-surface placeholder:text-outline focus:outline-none sm:text-base"
            />
            <button
              type="button"
              id="clearSearchBtn"
              class="hidden shrink-0 items-center gap-1 rounded-full bg-surface-container-highest px-2.5 py-1 text-xs font-semibold text-on-surface-variant transition hover:bg-outline-variant/40 hover:text-on-surface"
              aria-label="Hapus pencarian"
            >
              <span class="material-symbols-outlined text-[15px]">close</span>
              <span>Hapus</span>
            </button>
            <kbd class="hidden rounded-lg border border-outline-variant/40 bg-surface-container px-2 py-0.5 font-mono text-[11px] font-semibold text-primary sm:inline-block">/</kbd>
          </div>

          <button
            type="button"
            id="searchSubmitBtn"
            class="flex w-full shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-full bg-tertiary px-6 py-3 text-sm font-bold text-on-tertiary shadow-md transition-all hover:bg-tertiary-fixed sm:w-auto"
          >
            <span>Cari Layanan</span>
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
          </button>
        </div>

        <!-- Quick Search Interactive Pills -->
        <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
          <span class="mr-1 text-xs font-semibold uppercase tracking-wider text-outline">Populer:</span>
          <button type="button" data-quick-search="Jadwal" class="quick-chip inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3.5 py-1.5 text-xs font-medium text-on-surface shadow-sm transition-all hover:border-tertiary/50 hover:bg-surface-container-highest">
            <span class="h-1.5 w-1.5 rounded-full bg-tertiary"></span>
            Jadwal
          </button>
          <button type="button" data-quick-search="TOEFL" class="quick-chip inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3.5 py-1.5 text-xs font-medium text-on-surface shadow-sm transition-all hover:border-tertiary/50 hover:bg-surface-container-highest">
            <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
            TOEFL &amp; Sertifikasi
          </button>
          <button type="button" data-quick-search="Laporan" class="quick-chip inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3.5 py-1.5 text-xs font-medium text-on-surface shadow-sm transition-all hover:border-tertiary/50 hover:bg-surface-container-highest">
            <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
            Laporan PKL/PBL/PjBL
          </button>
          <button type="button" data-quick-search="Yudisium" class="quick-chip inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3.5 py-1.5 text-xs font-medium text-on-surface shadow-sm transition-all hover:border-tertiary/50 hover:bg-surface-container-highest">
            <span class="h-1.5 w-1.5 rounded-full bg-tertiary"></span>
            Yudisium
          </button>
          <button type="button" data-quick-search="PDDikti" class="quick-chip inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3.5 py-1.5 text-xs font-medium text-on-surface shadow-sm transition-all hover:border-tertiary/50 hover:bg-surface-container-highest">
            <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
            PDDikti
          </button>
          <button type="button" data-quick-search="Perpus" class="quick-chip inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3.5 py-1.5 text-xs font-medium text-on-surface shadow-sm transition-all hover:border-tertiary/50 hover:bg-surface-container-highest">
            <span class="h-1.5 w-1.5 rounded-full bg-secondary"></span>
            Perpustakaan
          </button>
          <button type="button" data-quick-search="Cuti" class="quick-chip inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3.5 py-1.5 text-xs font-medium text-on-surface shadow-sm transition-all hover:border-tertiary/50 hover:bg-surface-container-highest">
            <span class="h-1.5 w-1.5 rounded-full bg-tertiary"></span>
            Cuti / Undur Diri
          </button>
        </div>

        <!-- Mobile Quick Nav Pills (visible < lg) -->
        <div id="mobilePrimaryNav" class="mt-6 flex w-full items-center justify-center gap-2 overflow-x-auto pb-1 no-scrollbar lg:hidden">
          <a href="#layanan-populer" data-mobile-nav-key="pintasan" class="mobile-nav-pill shrink-0 rounded-full border border-outline-variant/25 bg-surface-container-low px-3.5 py-1.5 text-xs font-semibold text-on-surface-variant transition-all">Pintasan</a>
          <a href="#layanan" data-mobile-nav-key="direktori" class="mobile-nav-pill shrink-0 rounded-full border border-outline-variant/25 bg-surface-container-low px-3.5 py-1.5 text-xs font-semibold text-on-surface-variant transition-all">Direktori</a>
          <button type="button" id="mobileToeflShortcut" data-mobile-nav-key="toefl" class="mobile-nav-pill shrink-0 rounded-full border border-tertiary/40 bg-tertiary/10 px-3.5 py-1.5 text-xs font-semibold text-tertiary transition-all">TOEFL &amp; Sertifikasi</button>
          <a href="#kontak-resmi" data-mobile-nav-key="kontak" class="mobile-nav-pill shrink-0 rounded-full border border-outline-variant/25 bg-surface-container-low px-3.5 py-1.5 text-xs font-semibold text-on-surface-variant transition-all">Kontak Resmi</a>
        </div>
      </div>
    </section>

    <!-- 3. PINTASAN POPULER (4 Vibrant Bento Cards — Dinamis dari Data Layanan Portal) -->
    <section id="layanan-populer" class="w-full scroll-mt-24 px-4 py-8 sm:px-8 lg:py-10">
      <div class="mx-auto max-w-7xl">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
          <div>
            <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-outline-variant/20 bg-surface-container-low px-3.5 py-1">
              <span class="h-2 w-2 animate-pulse rounded-full bg-tertiary"></span>
              <span class="text-xs font-bold uppercase tracking-wider text-tertiary">Pintasan Populer</span>
              <span class="text-xs text-on-surface-variant">— Akses Cepat Unit Kampus</span>
            </div>
            <h2 class="font-headline text-2xl font-bold tracking-tight text-on-surface sm:text-4xl">
              Layanan Prioritas Mahasiswa
            </h2>
          </div>
          <p class="max-w-sm text-sm text-on-surface-variant">
            Pilih pintasan di bawah ini untuk langsung melompat ke kelompok tautan layanan terkait di direktori portal.
          </p>
        </div>

        <!-- Bento Cards rendered dynamically from SERVICE_CARDS -->
        <div id="bentoGrid" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4"></div>
      </div>
    </section>

    <!-- 4. DIREKTORI LENGKAP LAYANAN MAHASISWA -->
    <section id="layanan" class="w-full scroll-mt-24 px-4 py-12 sm:px-8">
      <div class="mx-auto max-w-7xl">
        <div class="mx-auto mb-9 max-w-2xl text-center">
          <span class="mb-3 inline-block rounded-full border border-outline-variant/20 bg-surface-container px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-primary">
            Katalog Layanan Digital
          </span>
          <h2 class="font-headline text-2xl font-bold tracking-tight text-on-surface sm:text-4xl">
            Direktori Lengkap Layanan Mahasiswa
          </h2>
          <p class="mt-2.5 text-sm text-on-surface-variant sm:text-base">
            Pilih unit atau ketik kata kunci untuk menyaring seluruh formulir, jadwal, dokumen pedoman, dan portal resmi UTDI.
          </p>
        </div>

        <!-- Category Filter Pills + Result Counter -->
        <div class="mb-8 flex flex-col items-center gap-3">
          <div id="categoryFilters" class="flex w-full items-center justify-start gap-2 overflow-x-auto pb-2 no-scrollbar sm:justify-center" role="tablist" aria-label="Filter kategori layanan">
            <!-- Rendered by JS -->
          </div>

          <div class="flex flex-wrap items-center justify-center gap-3 text-xs text-on-surface-variant sm:text-sm">
            <p id="resultSummary" aria-live="polite" class="font-medium"></p>
            <button
              type="button"
              id="resetAllBtn"
              class="hidden items-center gap-1.5 rounded-full border border-tertiary/40 bg-tertiary/15 px-3 py-1 text-xs font-bold text-tertiary transition hover:bg-tertiary hover:text-on-tertiary"
            >
              <span class="material-symbols-outlined text-[14px]">restart_alt</span>
              Reset Filter
            </button>
          </div>
        </div>

        <!-- Dynamic Sections & Service Cards Rendered Here -->
        <div id="servicesContainer" class="space-y-12"></div>

        <!-- Empty Search State -->
        <div id="emptyState" class="mt-6 hidden rounded-3xl border border-dashed border-outline-variant/50 bg-surface-container-low px-6 py-16 text-center shadow-vibrant-card">
          <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-surface-container-highest text-tertiary">
            <span class="material-symbols-outlined text-[34px]">search_off</span>
          </div>
          <h3 class="font-headline text-xl font-bold text-on-surface">Layanan tidak ditemukan</h3>
          <p class="mx-auto mt-2 max-w-md text-sm text-on-surface-variant">
            Tidak ada tautan yang cocok dengan kata kunci <span id="emptyQueryText" class="font-semibold text-tertiary"></span> pada kategori terpilih.
          </p>
          <button
            type="button"
            id="emptyResetBtn"
            class="mt-5 inline-flex items-center gap-2 rounded-full bg-tertiary px-5 py-2.5 text-sm font-bold text-on-tertiary shadow-md transition hover:bg-tertiary-fixed"
          >
            <span class="material-symbols-outlined text-[18px]">refresh</span>
            Tampilkan Semua Layanan
          </button>
        </div>
      </div>
    </section>

    <!-- 5. TANYA JAWAB LAYANAN (Accordion Vibrant Edition) -->
    <section id="faq-section" class="w-full scroll-mt-24 px-4 py-10 sm:px-8">
      <div class="mx-auto max-w-4xl">
        <div class="mb-9 text-center">
          <span class="mb-3 inline-block rounded-full border border-outline-variant/20 bg-surface-container-high px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-tertiary">
            Tanya Jawab Layanan
          </span>
          <h2 class="font-headline text-2xl font-bold tracking-tight text-on-surface sm:text-4xl">
            Pertanyaan Seputar Portal UTDI
          </h2>
          <p class="mt-2 text-sm text-on-surface-variant sm:text-base">
            Panduan cepat mengatasi kendala akses formulir, pencarian jadwal, dan pengurusan berkas unit kampus.
          </p>
        </div>

        <div class="space-y-4">
          <div class="faq-item overflow-hidden rounded-2xl border border-outline-variant/20 bg-surface-container transition-all duration-300">
            <button type="button" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-headline text-base font-semibold text-on-surface transition-colors hover:text-tertiary sm:text-lg" onclick="toggleFaq(this)">
              <span>Mengapa muncul pesan "Anda memerlukan izin" saat membuka beberapa Google Form?</span>
              <span class="material-symbols-outlined faq-icon rotate-180 text-tertiary transition-transform duration-300">expand_more</span>
            </button>
            <div class="faq-content block border-t border-outline-variant/20 px-6 pb-6 pt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
              Formulir dengan label <strong class="text-tertiary">Wajib Akun Student</strong> hanya dapat diakses menggunakan akun email resmi mahasiswa (<code class="rounded bg-surface-container-high px-2 py-0.5 font-mono text-xs text-primary">@students.utdi.ac.id</code>). Pastikan Anda login atau beralih ke akun student di browser terlebih dahulu sebelum membuka tautan.
            </div>
          </div>

          <div class="faq-item overflow-hidden rounded-2xl border border-outline-variant/20 bg-surface-container transition-all duration-300">
            <button type="button" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-headline text-base font-semibold text-on-surface transition-colors hover:text-tertiary sm:text-lg" onclick="toggleFaq(this)">
              <span>Di mana saya bisa melihat jadwal kuliah dan jadwal praktikum terbaru?</span>
              <span class="material-symbols-outlined faq-icon text-outline transition-transform duration-300">expand_more</span>
            </button>
            <div class="faq-content hidden border-t border-outline-variant/20 px-6 pb-6 pt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
              Jadwal kuliah aktif tersedia pada kategori <strong>Akademik</strong> di kartu <em>Jadwal Kuliah &amp; Akreditasi</em>, sedangkan jadwal praktikum laboratorium tersedia pada kategori <strong>UPT Lab &amp; Sertifikasi</strong> di kartu <em>Info, Jadwal Praktikum &amp; Sertifikasi</em>. Anda juga bisa menekan tombol <kbd class="rounded bg-surface-container-high px-1.5 py-0.5 font-mono text-xs text-primary">/</kbd> lalu mengetik <strong>Jadwal</strong>.
            </div>
          </div>

          <div class="faq-item overflow-hidden rounded-2xl border border-outline-variant/20 bg-surface-container transition-all duration-300">
            <button type="button" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-headline text-base font-semibold text-on-surface transition-colors hover:text-tertiary sm:text-lg" onclick="toggleFaq(this)">
              <span>Bagaimana cara mendaftar Tes TOEFL Like atau mengajukan pengesahan sertifikat?</span>
              <span class="material-symbols-outlined faq-icon text-outline transition-transform duration-300">expand_more</span>
            </button>
            <div class="faq-content hidden border-t border-outline-variant/20 px-6 pb-6 pt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
              Klik menu <strong>TOEFL &amp; Sertifikasi</strong> di navigasi atas atau buka kartu <em>Formulir Tes TOEFL &amp; Sertifikasi</em>. Di dalamnya tersedia formulir pengesahan sertifikat untuk Yudisium, verifikasi tempat pelatihan untuk Tugas Akhir, dan pendaftaran Tes TOEFL Like (wajib menggunakan akun student UTDI).
            </div>
          </div>

          <div class="faq-item overflow-hidden rounded-2xl border border-outline-variant/20 bg-surface-container transition-all duration-300">
            <button type="button" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-headline text-base font-semibold text-on-surface transition-colors hover:text-tertiary sm:text-lg" onclick="toggleFaq(this)">
              <span>Ke mana harus menghubungi jika ada kendala administrasi, lab, atau unggah laporan?</span>
              <span class="material-symbols-outlined faq-icon text-outline transition-transform duration-300">expand_more</span>
            </button>
            <div class="faq-content hidden border-t border-outline-variant/20 px-6 pb-6 pt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
              Silakan hubungi unit terkait pada bagian <strong>Kontak Resmi UTDI</strong> di bawah: WhatsApp Akademik untuk urusan KRS/cuti/yudisium/PDDikti, WhatsApp atau Email UPT Lab untuk praktikum/TOEFL/sertifikat, dan Email atau Instagram Perpustakaan untuk katalog buku maupun unggah laporan TA/PKL/PBL/PjBL.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6. HELPDESK CALLOUT BANNER & KONTAK RESMI UTDI -->
    <section id="kontak-resmi" class="mb-8 w-full scroll-mt-24 px-4 py-12 sm:px-8">
      <div class="mx-auto max-w-7xl space-y-8">
        <!-- Sunny Yellow Vibrant Callout Banner -->
        <div class="relative overflow-hidden rounded-3xl bg-[#FEF08A] p-7 text-[#111827] shadow-[0_20px_50px_rgba(254,240,138,0.16)] sm:p-10 lg:p-12">
          <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-[#FDE047] opacity-60"></div>
          <div class="pointer-events-none absolute -bottom-20 right-1/4 h-48 w-48 rounded-full bg-[#FED7AA] opacity-50"></div>

          <div class="relative z-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
            <div class="space-y-3 lg:col-span-8">
              <div class="inline-flex items-center gap-2 rounded-full bg-[#0A1E42] px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[#FEF08A]">
                <span class="material-symbols-outlined text-[16px]">support_agent</span>
                Pusat Bantuan &amp; Layanan Resmi
              </div>
              <h2 class="font-headline text-2xl font-extrabold tracking-tight text-[#0A1E42] sm:text-4xl">
                Kontak WhatsApp &amp; Email Resmi UTDI
              </h2>
              <p class="max-w-2xl text-sm leading-relaxed text-[#1f2937] sm:text-base">
                Mengalami kendala akses formulir, jadwal kuliah/praktikum, atau administrasi? Hubungi unit layanan resmi kampus berikut.
              </p>
              <div class="rounded-2xl border border-[#0A1E42]/15 bg-[#0A1E42]/5 px-4 py-3 text-xs leading-relaxed text-[#0A1E42]">
                <strong class="font-bold">Catatan Keamanan Penting:</strong>
                Seluruh kontak layanan resmi UTDI tidak pernah meminta kata sandi (password), kode OTP, maupun kredensial akun Student Anda dengan alasan apa pun. Waspadai penipuan yang mengatasnamakan pihak kampus.
              </div>
            </div>

            <div class="flex flex-col justify-center gap-3 sm:flex-row lg:col-span-4 lg:flex-col">
              <a
                href="https://api.whatsapp.com/send?phone=6289504000232"
                target="_blank"
                rel="noopener noreferrer"
                class="flex items-center justify-center gap-2 rounded-full bg-[#0A1E42] px-6 py-3.5 text-center text-sm font-bold text-white shadow-lg transition-all hover:bg-[#112B5E]"
              >
                <span class="material-symbols-outlined text-[20px] text-[#4ade80]">chat</span>
                <span>WhatsApp Akademik UTDI</span>
              </a>
              <a
                href="https://api.whatsapp.com/send?phone=628159777143"
                target="_blank"
                rel="noopener noreferrer"
                class="flex items-center justify-center gap-2 rounded-full bg-white px-6 py-3.5 text-center text-sm font-bold text-[#0A1E42] shadow-sm transition-all hover:bg-[#f3f4f6]"
              >
                <span class="material-symbols-outlined text-[20px] text-[#0284c7]">science</span>
                <span>WhatsApp UPT Lab &amp; Sertifikasi</span>
              </a>
            </div>
          </div>
        </div>

        <!-- 3 Official Unit Contact Cards (Rendered dynamically from OFFICIAL_CONTACTS) -->
        <div id="officialContactsGrid" class="grid grid-cols-1 gap-6 md:grid-cols-3"></div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="mt-auto w-full border-t border-outline-variant/20 bg-surface-container-lowest py-10 text-on-surface-variant">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 sm:px-6 md:grid-cols-2 lg:grid-cols-12 lg:px-8">
      <div class="space-y-3 lg:col-span-5">
        <div class="flex items-center gap-2.5">
          @include('partials.utdi-brand', [
            'logoClass' => 'h-9 w-9',
            'wordmarkClass' => 'h-5',
          ])
          <span class="rounded-full bg-tertiary px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-on-tertiary">Portal Mahasiswa</span>
        </div>
        <p class="max-w-md text-xs leading-relaxed text-on-surface-variant sm:text-sm">
          Portal Layanan Mahasiswa — Universitas Teknologi Digital Indonesia (UTDI).<br />
          Seluruh tautan mengarah ke portal, dokumen, dan formulir resmi unit terkait di lingkungan kampus UTDI.
        </p>
      </div>

      <div class="space-y-3 lg:col-span-4">
        <h3 class="font-headline text-base font-bold text-on-surface">Navigasi Cepat</h3>
        <ul class="space-y-2 text-xs sm:text-sm">
          <li class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px] text-tertiary">arrow_forward</span>
            <a href="#layanan-populer" data-nav-key="pintasan" class="transition-colors hover:text-on-surface">Pintasan Layanan Prioritas</a>
          </li>
          <li class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px] text-tertiary">arrow_forward</span>
            <a href="#layanan" data-nav-key="direktori" class="transition-colors hover:text-on-surface">Direktori Lengkap Layanan</a>
          </li>
          <li class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px] text-tertiary">arrow_forward</span>
            <a href="#faq-section" class="transition-colors hover:text-on-surface">Tanya Jawab Layanan</a>
          </li>
          <li class="flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px] text-tertiary">arrow_forward</span>
            <a href="#kontak-resmi" data-nav-key="kontak" class="transition-colors hover:text-on-surface">Kontak Resmi Kampus</a>
          </li>
        </ul>
      </div>

      <div class="space-y-3 lg:col-span-3">
        <h3 class="font-headline text-base font-bold text-on-surface">Akses &amp; Pengelola</h3>
        <p class="text-xs leading-relaxed text-on-surface-variant">
          Kelola daftar tautan layanan dan jadwal tayang melalui dashboard pengelola portal.
        </p>
        <div class="flex flex-wrap items-center gap-2.5 pt-1">
          <a href="#top" data-nav-key="beranda" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/30 bg-surface-container px-4 py-2 text-xs font-semibold text-on-surface transition hover:border-primary/50 hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-[16px]">arrow_upward</span>
            Kembali ke Atas
          </a>

          @auth
            <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-1.5 rounded-full bg-tertiary px-4 py-2 text-xs font-bold text-on-tertiary transition hover:bg-tertiary-fixed">
              <span class="material-symbols-outlined text-[15px]">dashboard</span>
              Dashboard Admin
            </a>
          @else
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/30 bg-surface-container px-4 py-2 text-xs font-semibold text-on-surface transition hover:border-tertiary/50 hover:text-tertiary">
              <span class="material-symbols-outlined text-[15px]">lock</span>
              Admin
            </a>
          @endauth
        </div>
      </div>
    </div>

    <div class="mx-auto mt-8 flex max-w-7xl flex-col items-center justify-between gap-2 border-t border-outline-variant/20 px-4 pt-6 text-center text-xs text-on-surface-variant sm:flex-row sm:px-6 sm:text-left lg:px-8">
      <p>
        © 2026 Student Staff. All Right Reserved. Design by
        <a href="https://www.instagram.com/wikawkwk?gwpx=NDI2ZXphNXNpZGVz" target="_blank" rel="noopener noreferrer" class="font-semibold text-tertiary hover:underline">@wikawkwk</a>
      </p>
      <p class="text-primary-fixed-dim">Universitas Teknologi Digital Indonesia</p>
    </div>
  </footer>

  <!-- Toast Notification -->
  <div
    id="toast"
    role="status"
    aria-live="polite"
    class="pointer-events-none fixed bottom-5 right-5 z-50 flex translate-y-4 items-center gap-2.5 rounded-2xl border border-tertiary/30 bg-surface-container-high px-5 py-3.5 text-sm font-medium text-on-surface opacity-0 shadow-2xl transition-all duration-200"
  >
    <span class="material-symbols-outlined text-[20px] text-tertiary">check_circle</span>
    <span id="toastMessage">Disalin ke papan klip</span>
  </div>

  <script>
    // =========================================================================
    // DATA SOURCE FROM LARAVEL CONTROLLER
    // =========================================================================

    const CATEGORIES = @json($categoriesPayload);

    const SERVICE_CARDS = @json($serviceCardsPayload);

    const OFFICIAL_CONTACTS = [
      {
        unit: 'Akademik UTDI',
        badge: 'Layanan Akademik',
        description: 'Konsultasi jadwal kuliah, cuti, undur diri, perubahan data PDDikti, dan administrasi yudisium.',
        items: [
          {
            label: 'WhatsApp Akademik UTDI',
            display: '+62 895-0400-0232',
            copyValue: '089504000232',
            href: 'https://api.whatsapp.com/send?phone=6289504000232',
            type: 'whatsapp',
            cta: 'Chat WhatsApp',
          },
          {
            label: 'Instagram UTDI',
            display: '@utdi_official',
            copyValue: 'https://www.instagram.com/utdi_official/',
            href: 'https://www.instagram.com/utdi_official/',
            type: 'instagram',
            cta: 'Buka IG',
          },
        ],
      },
      {
        unit: 'UPT Lab & Sertifikasi',
        badge: 'Lab, TOEFL & Sertifikasi',
        description: 'Informasi jadwal praktikum, peraturan lab, sertifikasi kompetensi, serta pendaftaran Tes TOEFL.',
        items: [
          {
            label: 'WhatsApp UPT Lab & Sertifikasi',
            display: '+62 815-9777-143',
            copyValue: '08159777143',
            href: 'https://api.whatsapp.com/send?phone=628159777143',
            type: 'whatsapp',
            cta: 'Chat WhatsApp',
          },
          {
            label: 'Email Resmi UPT Lab',
            display: 'upt.lab@utdi.ac.id',
            copyValue: 'upt.lab@utdi.ac.id',
            href: 'mailto:upt.lab@utdi.ac.id',
            type: 'email',
            cta: 'Kirim Email',
          },
        ],
      },
      {
        unit: 'Perpustakaan UTDI',
        badge: 'Pustaka & Karya Ilmiah',
        description: 'Bantuan akses katalog buku, repositori Eprints, serta verifikasi unggah TA, PKL, PBL, dan PjBL.',
        items: [
          {
            label: 'Email Resmi Perpustakaan',
            display: 'perpus@utdi.ac.id',
            copyValue: 'perpus@utdi.ac.id',
            href: 'mailto:perpus@utdi.ac.id',
            type: 'email',
            cta: 'Kirim Email',
          },
          {
            label: 'Instagram Perpustakaan',
            display: '@perpustakaan_utdi',
            copyValue: 'https://www.instagram.com/perpustakaan_utdi/',
            href: 'https://www.instagram.com/perpustakaan_utdi/',
            type: 'instagram',
            cta: 'Buka IG',
          },
        ],
      },
    ];

    // =========================================================================
    // HELPERS & METADATA MAPS
    // =========================================================================

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function safeUrl(url) {
      const trimmed = String(url || '').trim();
      if (/^(https?:|mailto:|\/|#)/i.test(trimmed)) {
        return escapeHtml(trimmed);
      }
      return '#';
    }

    function escapeRegex(str) {
      return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function highlightText(text, query) {
      if (!query) return escapeHtml(text);
      const tokens = query
        .trim()
        .split(/\s+/)
        .filter((t) => t.length > 0);
      if (tokens.length === 0) return escapeHtml(text);

      const sortedTokens = [...new Set(tokens)].sort((a, b) => b.length - a.length);
      const pattern = new RegExp(`(${sortedTokens.map(escapeRegex).join('|')})`, 'gi');
      const parts = String(text).split(pattern);

      return parts
        .map((part, idx) => {
          if (idx % 2 === 1) {
            return `<mark class="search-highlight">${escapeHtml(part)}</mark>`;
          }
          return escapeHtml(part);
        })
        .join('');
    }

    function getCardIconSvg(iconName, className = 'h-5 w-5') {
      const icons = {
        'book-open': `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>`,
        calendar: `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>`,
        'clipboard-check': `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/></svg>`,
        library: `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m16 6 4 14"/><path d="M12 6v14"/><path d="M8 8v12"/><path d="M4 4v16"/></svg>`,
        upload: `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>`,
        cpu: `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/></svg>`,
        'shield-check': `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/></svg>`,
        award: `<svg class="${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>`,
      };
      return icons[iconName] || icons['book-open'];
    }

    function getLinkTypeMeta(type) {
      const map = {
        form: {
          bg: 'bg-violet-500/15 text-violet-200 ring-violet-400/30',
          iconBg: 'bg-violet-500/20 text-violet-300',
          icon: `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 15h6"/><path d="M9 11h6"/></svg>`,
        },
        sheet: {
          bg: 'bg-emerald-500/15 text-emerald-200 ring-emerald-400/30',
          iconBg: 'bg-emerald-500/20 text-emerald-300',
          icon: `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M3 15h18"/><path d="M9 3v18"/></svg>`,
        },
        'drive-folder': {
          bg: 'bg-sky-500/15 text-sky-200 ring-sky-400/30',
          iconBg: 'bg-sky-500/20 text-sky-300',
          icon: `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/></svg>`,
        },
        'drive-file': {
          bg: 'bg-blue-500/15 text-blue-200 ring-blue-400/30',
          iconBg: 'bg-blue-500/20 text-blue-300',
          icon: `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>`,
        },
        web: {
          bg: 'bg-secondary-container/45 text-primary ring-primary/30',
          iconBg: 'bg-secondary-container/60 text-primary',
          icon: `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>`,
        },
        whatsapp: {
          bg: 'bg-teal-500/15 text-teal-200 ring-teal-400/30',
          iconBg: 'bg-teal-500/20 text-teal-300',
          icon: `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>`,
        },
        email: {
          bg: 'bg-indigo-500/15 text-indigo-200 ring-indigo-400/30',
          iconBg: 'bg-indigo-500/20 text-indigo-300',
          icon: `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>`,
        },
        instagram: {
          bg: 'bg-pink-500/15 text-pink-200 ring-pink-400/30',
          iconBg: 'bg-pink-500/20 text-pink-300',
          icon: `<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>`,
        },
      };
      return map[type] || map.web;
    }

    function getCategoryTheme(category) {
      const themes = {
        Akademik: {
          badge: 'bg-secondary-container/45 text-primary ring-primary/30',
          iconBox: 'bg-secondary-container text-secondary-fixed',
          sectionAccent: 'border-primary',
        },
        Perpustakaan: {
          badge: 'bg-sky-500/15 text-sky-200 ring-sky-400/30',
          iconBox: 'bg-sky-700 text-white',
          sectionAccent: 'border-sky-400',
        },
        'UPT Lab & Sertifikasi': {
          badge: 'bg-amber-500/15 text-tertiary ring-tertiary/35',
          iconBox: 'bg-tertiary text-on-tertiary',
          sectionAccent: 'border-tertiary',
        },
      };
      return themes[category] || themes.Akademik;
    }

    // =========================================================================
    // STATE & DOM REFERENCES
    // =========================================================================

    const state = {
      activeCategory: 'Semua',
      searchQuery: '',
    };

    const searchInput = document.getElementById('searchInput');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const searchSubmitBtn = document.getElementById('searchSubmitBtn');
    const resetAllBtn = document.getElementById('resetAllBtn');
    const emptyResetBtn = document.getElementById('emptyResetBtn');
    const categoryFiltersEl = document.getElementById('categoryFilters');
    const servicesContainerEl = document.getElementById('servicesContainer');
    const bentoGridEl = document.getElementById('bentoGrid');
    const emptyStateEl = document.getElementById('emptyState');
    const emptyQueryTextEl = document.getElementById('emptyQueryText');
    const resultSummaryEl = document.getElementById('resultSummary');
    const officialContactsGridEl = document.getElementById('officialContactsGrid');
    const focusSearchBtn = document.getElementById('focusSearchBtn');
    const navToeflShortcut = document.getElementById('navToeflShortcut');
    const mobileToeflShortcut = document.getElementById('mobileToeflShortcut');
    const desktopNavEl = document.getElementById('desktopPrimaryNav');
    const mobileNavEl = document.getElementById('mobilePrimaryNav');

    function setActiveNav(key) {
      if (desktopNavEl) {
        desktopNavEl.querySelectorAll('.nav-pill[data-nav-key]').forEach((item) => {
          const isActive = item.dataset.navKey === key;
          const isToefl = item.dataset.navKey === 'toefl';
          const dot = item.querySelector('.nav-toefl-dot');

          item.classList.remove(
            'bg-primary',
            'text-on-primary',
            'font-bold',
            'font-semibold',
            'text-on-surface-variant',
            'hover:bg-surface-container-high',
            'hover:text-on-surface',
            'text-tertiary',
            'hover:bg-tertiary/15',
            'hover:text-tertiary-fixed',
          );

          if (isActive) {
            item.classList.add('bg-primary', 'font-bold', 'text-on-primary');
            item.setAttribute('aria-current', 'page');
            if (dot) {
              dot.classList.remove('bg-tertiary');
              dot.classList.add('bg-on-primary');
            }
          } else if (isToefl) {
            item.classList.add('font-semibold', 'text-tertiary', 'hover:bg-tertiary/15', 'hover:text-tertiary-fixed');
            item.removeAttribute('aria-current');
            if (dot) {
              dot.classList.remove('bg-on-primary');
              dot.classList.add('bg-tertiary');
            }
          } else {
            item.classList.add('font-semibold', 'text-on-surface-variant', 'hover:bg-surface-container-high', 'hover:text-on-surface');
            item.removeAttribute('aria-current');
          }
        });
      }

      if (mobileNavEl) {
        mobileNavEl.querySelectorAll('.mobile-nav-pill[data-mobile-nav-key]').forEach((item) => {
          const isActive = item.dataset.mobileNavKey === key;
          const isToefl = item.dataset.mobileNavKey === 'toefl';

          item.classList.remove(
            'border-primary',
            'bg-primary',
            'font-bold',
            'text-on-primary',
            'border-outline-variant/25',
            'bg-surface-container-low',
            'font-semibold',
            'text-on-surface-variant',
            'border-tertiary/40',
            'bg-tertiary/10',
            'text-tertiary',
          );

          if (isActive) {
            item.classList.add('border-primary', 'bg-primary', 'font-bold', 'text-on-primary');
          } else if (isToefl) {
            item.classList.add('border-tertiary/40', 'bg-tertiary/10', 'font-semibold', 'text-tertiary');
          } else {
            item.classList.add('border-outline-variant/25', 'bg-surface-container-low', 'font-semibold', 'text-on-surface-variant');
          }
        });
      }
    }

    document.querySelectorAll('[data-nav-key]').forEach((el) => {
      el.addEventListener('click', () => {
        setActiveNav(el.dataset.navKey);
      });
    });

    document.querySelectorAll('[data-mobile-nav-key]').forEach((el) => {
      el.addEventListener('click', () => {
        setActiveNav(el.dataset.mobileNavKey);
      });
    });

    const hashNavMap = {
      '#top': 'beranda',
      '#papan-pengumuman': 'pengumuman',
      '#layanan-populer': 'pintasan',
      '#layanan': 'direktori',
      '#kontak-resmi': 'kontak',
    };
    setActiveNav(hashNavMap[window.location.hash] || 'beranda');

    // =========================================================================
    // PINTASAN POPULER (4 VIBRANT BENTO CARDS FROM REAL PORTAL DATA)
    // =========================================================================

    function jumpToServiceCard(category, cardId) {
      state.activeCategory = category || 'Semua';
      state.searchQuery = '';
      searchInput.value = '';
      renderApp();

      requestAnimationFrame(() => {
        const el = document.getElementById(`card-${cardId}`);
        if (el) {
          el.scrollIntoView({ behavior: 'smooth', block: 'center' });
          el.classList.add('card-flash-ring');
          setTimeout(() => el.classList.remove('card-flash-ring'), 1600);
        } else {
          document.getElementById('layanan')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    }

    function renderBentoShortcuts() {
      if (!bentoGridEl) return;

      const sectionEl = document.getElementById('layanan-populer');
      if (SERVICE_CARDS.length === 0) {
        if (sectionEl) sectionEl.classList.add('hidden');
        return;
      }
      if (sectionEl) sectionEl.classList.remove('hidden');

      const palettes = [
        {
          cardClass: 'bg-[#FEF08A] text-[#0b1326] shadow-[0_10px_30px_rgba(254,240,138,0.16)]',
          badgeClass: 'bg-[#171f33] text-[#FEF08A]',
          iconWrapClass: 'bg-[#171f33]/10 text-[#171f33]',
          titleClass: 'text-[#0b1326]',
          subtitleClass: 'text-[#31394d]',
          dividerClass: 'border-[#171f33]/15',
          btnClass: 'bg-[#0b1326] hover:bg-[#171f33] text-white',
        },
        {
          cardClass: 'bg-[#BAE6FD] text-[#082f49] shadow-[0_10px_30px_rgba(186,230,253,0.16)]',
          badgeClass: 'bg-[#0284c7] text-white',
          iconWrapClass: 'bg-[#0369a1]/10 text-[#0369a1]',
          titleClass: 'text-[#082f49]',
          subtitleClass: 'text-[#0c4a6e]',
          dividerClass: 'border-[#0284c7]/20',
          btnClass: 'bg-[#0369a1] hover:bg-[#0284c7] text-white',
        },
        {
          cardClass: 'bg-[#FED7AA] text-[#7c2d12] shadow-[0_10px_30px_rgba(254,215,170,0.16)]',
          badgeClass: 'bg-[#ea580c] text-white',
          iconWrapClass: 'bg-[#c2410c]/10 text-[#c2410c]',
          titleClass: 'text-[#7c2d12]',
          subtitleClass: 'text-[#9a3412]',
          dividerClass: 'border-[#ea580c]/20',
          btnClass: 'bg-[#c2410c] hover:bg-[#ea580c] text-white',
        },
        {
          cardClass: 'bg-surface-container-high text-on-surface border border-outline-variant/25 shadow-vibrant-card',
          badgeClass: 'bg-tertiary text-on-tertiary',
          iconWrapClass: 'bg-surface-container-highest text-tertiary',
          titleClass: 'text-on-surface',
          subtitleClass: 'text-on-surface-variant',
          dividerClass: 'border-outline-variant/30',
          btnClass: 'bg-primary hover:bg-primary-fixed text-on-primary',
        },
      ];

      // Pick up to 4 representative distinct cards from real SERVICE_CARDS
      const pickers = [
        (c) => /jadwal|akreditasi/i.test(c.title),
        (c) => /yudisium|pddikti|cuti|administrasi/i.test(c.title),
        (c) => /perpustakaan|tugas akhir|laporan/i.test(`${c.category} ${c.title}`),
        (c) => /toefl|sertifikasi/i.test(c.title) || Boolean(c.requiresStudentAccount),
      ];

      const chosen = [];
      pickers.forEach((predicate) => {
        const match = SERVICE_CARDS.find((card) => !chosen.includes(card) && predicate(card));
        if (match) chosen.push(match);
      });

      SERVICE_CARDS.forEach((card) => {
        if (chosen.length < 4 && !chosen.includes(card)) {
          chosen.push(card);
        }
      });

      bentoGridEl.innerHTML = chosen
        .map((card, idx) => {
          const p = palettes[idx % palettes.length];
          const badgeLabel = card.requiresStudentAccount ? 'Wajib Akun Student' : card.category;

          return `
            <div class="group relative flex flex-col justify-between rounded-3xl p-6 transition-all duration-300 hover:-translate-y-1.5 sm:p-7 ${p.cardClass}">
              <div>
                <div class="mb-6 flex items-center justify-between gap-2">
                  <span class="rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider ${p.badgeClass}">
                    ${escapeHtml(badgeLabel)}
                  </span>
                  <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full ${p.iconWrapClass}">
                    ${getCardIconSvg(card.icon, 'h-5 w-5')}
                  </div>
                </div>
                <h3 class="font-headline text-xl font-bold leading-snug ${p.titleClass}">
                  ${escapeHtml(card.title)}
                </h3>
                <p class="mt-2.5 text-sm leading-relaxed ${p.subtitleClass}">
                  ${escapeHtml(card.subtitle || '')}
                </p>
              </div>
              <div class="mt-8 flex items-center justify-between gap-2 border-t pt-5 ${p.dividerClass}">
                <span class="text-xs font-bold opacity-80">${card.links.length} Tautan</span>
                <button
                  type="button"
                  data-jump-category="${escapeHtml(card.category)}"
                  data-jump-card="${escapeHtml(card.id)}"
                  class="bento-jump-btn inline-flex items-center gap-1.5 rounded-full px-4 py-2.5 text-xs font-bold shadow-sm transition-all group-hover:gap-2.5 sm:text-sm ${p.btnClass}"
                >
                  <span>Lihat Tautan</span>
                  <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </button>
              </div>
            </div>
          `;
        })
        .join('');

      bentoGridEl.querySelectorAll('.bento-jump-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          jumpToServiceCard(btn.dataset.jumpCategory, btn.dataset.jumpCard);
        });
      });
    }

    // =========================================================================
    // FILTERING LOGIC
    // =========================================================================

    function matchesTokens(haystack, tokens) {
      const normalized = haystack.toLowerCase();
      return tokens.every((token) => normalized.includes(token));
    }

    function getFilteredCards() {
      const query = state.searchQuery.trim().toLowerCase();
      const tokens = query.split(/\s+/).filter(Boolean);

      return SERVICE_CARDS.filter((card) => {
        if (state.activeCategory !== 'Semua' && card.category !== state.activeCategory) {
          return false;
        }
        return true;
      })
        .map((card) => {
          if (tokens.length === 0) {
            return { ...card, matchedLinks: card.links };
          }

          const cardMeta = `${card.title} ${card.subtitle || ''} ${card.category} ${card.warningBadge || ''} ${card.warningDetail || ''}`;

          const matchedLinks = card.links.filter((link) => {
            const combined = `${card.category} ${link.title} ${link.note || ''} ${link.typeLabel} ${link.keywords || ''} ${link.url}`;
            return matchesTokens(combined, tokens);
          });

          if (matchedLinks.length > 0) {
            return { ...card, matchedLinks };
          }

          if (matchesTokens(cardMeta, tokens)) {
            return { ...card, matchedLinks: card.links };
          }

          return null;
        })
        .filter(Boolean);
    }

    function countLinksByCategory(categoryId) {
      return SERVICE_CARDS.filter((c) => categoryId === 'Semua' || c.category === categoryId)
        .reduce((acc, c) => acc + c.links.length, 0);
    }

    // =========================================================================
    // RENDER FUNCTIONS (VIBRANT DARK CATALOG)
    // =========================================================================

    function renderCategoryFilters() {
      categoryFiltersEl.innerHTML = CATEGORIES.map((cat) => {
        const isActive = state.activeCategory === cat.id;
        const count = countLinksByCategory(cat.id);

        return `
          <button
            type="button"
            role="tab"
            aria-selected="${isActive}"
            data-category="${escapeHtml(cat.id)}"
            class="inline-flex shrink-0 items-center gap-2 rounded-full px-5 py-2.5 text-xs font-bold transition-all sm:text-sm ${
              isActive
                ? 'bg-tertiary text-on-tertiary shadow-[0_4px_18px_rgba(255,185,95,0.28)]'
                : 'border border-outline-variant/20 bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface'
            }"
          >
            <span>${escapeHtml(cat.label)}</span>
            <span class="rounded-full px-2 py-0.5 text-[11px] font-bold ${
              isActive ? 'bg-on-tertiary/15 text-on-tertiary' : 'bg-surface-container-highest text-primary'
            }">${count}</span>
          </button>
        `;
      }).join('');

      categoryFiltersEl.querySelectorAll('button[data-category]').forEach((btn) => {
        btn.addEventListener('click', () => {
          state.activeCategory = btn.dataset.category;
          renderApp();
        });
      });
    }

    function renderLinkItem(link, isWarningCard, query) {
      const meta = getLinkTypeMeta(link.type);
      const href = safeUrl(link.url);
      const isMailto = String(link.url || '').startsWith('mailto:');
      const targetAttr = isMailto ? '' : 'target="_blank" rel="noopener noreferrer"';

      return `
        <a
          href="${href}"
          ${targetAttr}
          class="group flex items-start justify-between gap-3 rounded-2xl border p-4 transition-all duration-150 ${
            isWarningCard
              ? 'border-tertiary/30 bg-surface-container-high/80 hover:border-tertiary/70 hover:bg-surface-container-highest'
              : 'border-outline-variant/20 bg-surface-container-high/60 hover:border-primary/45 hover:bg-surface-container-highest'
          }"
        >
          <div class="flex min-w-0 items-start gap-3">
            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition-transform group-hover:scale-105 ${meta.iconBg}">
              ${meta.icon}
            </span>
            <div class="min-w-0">
              <p class="text-sm font-semibold text-on-surface transition-colors group-hover:text-primary">
                ${highlightText(link.title, query)}
              </p>
              ${
                link.note
                  ? `<p class="mt-1 text-xs leading-relaxed text-on-surface-variant">${highlightText(link.note, query)}</p>`
                  : ''
              }
              <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ${meta.bg}">
                  ${escapeHtml(link.typeLabel)}
                </span>
                ${
                  isWarningCard
                    ? `<span class="inline-flex items-center gap-1 rounded-full bg-tertiary/15 px-2.5 py-0.5 text-[11px] font-bold text-tertiary ring-1 ring-tertiary/35">
                        <span class="material-symbols-outlined text-[12px]">lock</span>
                        Akun Student
                      </span>`
                    : ''
                }
              </div>
            </div>
          </div>

          <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-surface-container text-on-surface-variant transition-all group-hover:bg-primary group-hover:text-on-primary">
            <span class="material-symbols-outlined text-[16px]">north_east</span>
          </span>
        </a>
      `;
    }

    function renderServiceCard(card, query) {
      const theme = getCategoryTheme(card.category);
      const isWarning = Boolean(card.requiresStudentAccount);
      const colSpanClass = card.colSpan === 2 ? 'lg:col-span-2' : '';

      let linksGridClass = 'grid grid-cols-1 gap-3';
      if (card.colSpan === 2) {
        if (card.matchedLinks.length === 3 && isWarning) {
          linksGridClass = 'grid grid-cols-1 gap-3 md:grid-cols-3';
        } else if (card.matchedLinks.length > 1) {
          linksGridClass = 'grid grid-cols-1 gap-3 md:grid-cols-2';
        }
      }

      return `
        <article
          id="card-${escapeHtml(card.id)}"
          class="animate-card-in scroll-mt-24 flex flex-col rounded-3xl border p-6 shadow-vibrant-card transition-all duration-200 sm:p-7 ${colSpanClass} ${
            isWarning
              ? 'border-tertiary/55 bg-gradient-to-b from-[#251d14] via-surface-container-low to-surface-container-low ring-1 ring-tertiary/25'
              : 'border-outline-variant/25 bg-surface-container-low hover:border-primary/35 hover:bg-surface-container'
          }"
        >
          <!-- Card Header -->
          <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex items-start gap-4">
              <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl shadow-sm ${
                isWarning ? 'bg-tertiary text-on-tertiary' : theme.iconBox
              }">
                ${getCardIconSvg(card.icon, 'h-5 w-5')}
              </div>
              <div>
                <div class="flex flex-wrap items-center gap-2">
                  <span class="inline-flex items-center rounded-full px-3 py-0.5 text-[11px] font-semibold ring-1 ${theme.badge}">
                    ${escapeHtml(card.category)}
                  </span>
                  ${
                    isWarning
                      ? `<span class="inline-flex items-center gap-1.5 rounded-full bg-[#ef4444] px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wide text-white shadow-sm">
                          <span class="material-symbols-outlined text-[14px]">warning</span>
                          ${escapeHtml(card.warningBadge)}
                        </span>`
                      : ''
                  }
                </div>
                <h3 class="mt-2 font-headline text-lg font-bold text-on-surface sm:text-xl">
                  ${highlightText(card.title, query)}
                </h3>
                ${
                  card.subtitle
                    ? `<p class="mt-1 text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                        ${highlightText(card.subtitle, query)}
                      </p>`
                    : ''
                }
              </div>
            </div>
          </div>

          ${
            isWarning
              ? `<div class="mt-5 flex items-start gap-3 rounded-2xl border border-tertiary/35 bg-tertiary-container/70 px-4 py-3.5 text-tertiary-fixed">
                  <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-tertiary text-on-tertiary">
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                  </div>
                  <div class="text-xs leading-relaxed sm:text-sm">
                    <p class="font-bold text-tertiary">Perhatian: Wajib Akun Student UTDI</p>
                    <p class="mt-0.5 text-tertiary-fixed/90">${escapeHtml(card.warningDetail)}</p>
                  </div>
                </div>`
              : ''
          }

          <!-- Links List -->
          <div class="mt-5 ${linksGridClass}">
            ${card.matchedLinks.map((link) => renderLinkItem(link, isWarning, query)).join('')}
          </div>
        </article>
      `;
    }

    function renderServices() {
      const query = state.searchQuery.trim();
      const filteredCards = getFilteredCards();

      clearSearchBtn.classList.toggle('hidden', query.length === 0);
      clearSearchBtn.classList.toggle('inline-flex', query.length > 0);

      const isFiltered = query.length > 0 || state.activeCategory !== 'Semua';
      resetAllBtn.classList.toggle('hidden', !isFiltered);
      resetAllBtn.classList.toggle('inline-flex', isFiltered);

      const totalMatchedLinks = filteredCards.reduce((sum, c) => sum + c.matchedLinks.length, 0);
      if (resultSummaryEl) {
        if (query.length > 0) {
          resultSummaryEl.innerHTML = `Ditemukan <strong class="text-tertiary">${totalMatchedLinks} tautan</strong> pada <strong class="text-primary">${filteredCards.length} kartu</strong>`;
        } else if (state.activeCategory !== 'Semua') {
          resultSummaryEl.innerHTML = `Kategori <strong class="text-tertiary">${escapeHtml(state.activeCategory)}</strong> • ${totalMatchedLinks} tautan tersedia`;
        } else {
          resultSummaryEl.innerHTML = `Menampilkan seluruh <strong class="text-primary">${totalMatchedLinks} tautan</strong> dalam ${filteredCards.length} kelompok layanan`;
        }
      }

      if (filteredCards.length === 0) {
        servicesContainerEl.innerHTML = '';
        emptyStateEl.classList.remove('hidden');
        emptyQueryTextEl.textContent = query ? `"${query}"` : '';
        return;
      }

      emptyStateEl.classList.add('hidden');

      const preferredOrder = ['Akademik', 'Perpustakaan', 'UPT Lab & Sertifikasi'];
      const presentCategories = [...new Set(filteredCards.map((c) => c.category))];
      const orderedCategories = [
        ...preferredOrder.filter((name) => presentCategories.includes(name)),
        ...presentCategories.filter((name) => !preferredOrder.includes(name)),
      ];

      const sectionsHtml = orderedCategories
        .map((catName) => {
          const cardsInCat = filteredCards.filter((c) => c.category === catName);
          if (cardsInCat.length === 0) return '';

          const catObj = CATEGORIES.find((c) => c.id === catName);
          const theme = getCategoryTheme(catName);
          const sectionSlug = catName.replace(/\W+/g, '-').toLowerCase();

          return `
            <section aria-labelledby="section-${escapeHtml(sectionSlug)}">
              <div class="mb-6 flex flex-col gap-2 border-l-4 ${theme.sectionAccent} pl-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                  <h3 id="section-${escapeHtml(sectionSlug)}" class="font-headline text-xl font-bold tracking-tight text-on-surface sm:text-2xl">
                    ${escapeHtml(catName)}
                  </h3>
                  <p class="mt-0.5 text-xs text-on-surface-variant sm:text-sm">${escapeHtml(catObj ? catObj.description : '')}</p>
                </div>
              </div>

              <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                ${cardsInCat.map((card) => renderServiceCard(card, query)).join('')}
              </div>
            </section>
          `;
        })
        .join('');

      servicesContainerEl.innerHTML = sectionsHtml;
    }

    function renderOfficialContacts() {
      officialContactsGridEl.innerHTML = OFFICIAL_CONTACTS.map((group) => {
        const itemsHtml = group.items
          .map((item) => {
            const href = safeUrl(item.href);
            const isMailto = String(item.href || '').startsWith('mailto:');
            const targetAttr = isMailto ? '' : 'target="_blank" rel="noopener noreferrer"';
            const meta = getLinkTypeMeta(item.type);

            return `
              <div class="rounded-2xl border border-outline-variant/20 bg-surface-container-high/70 p-4 transition hover:border-primary/35 hover:bg-surface-container-highest">
                <div class="flex items-center justify-between gap-2">
                  <span class="text-[11px] font-semibold uppercase tracking-wider text-primary">${escapeHtml(item.label)}</span>
                  <button
                    type="button"
                    data-copy="${escapeHtml(item.copyValue)}"
                    class="copy-btn inline-flex items-center gap-1 rounded-full bg-surface-container px-2.5 py-1 text-[11px] font-semibold text-on-surface-variant transition hover:bg-tertiary hover:text-on-tertiary"
                    title="Salin ${escapeHtml(item.display)}"
                  >
                    <span class="material-symbols-outlined text-[13px]">content_copy</span>
                    Salin
                  </button>
                </div>
                <p class="mt-1.5 truncate text-sm font-bold text-on-surface sm:text-base">${escapeHtml(item.display)}</p>
                <a
                  href="${href}"
                  ${targetAttr}
                  class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-full bg-primary px-4 py-2 text-xs font-bold text-on-primary shadow-sm transition hover:bg-primary-fixed"
                >
                  ${meta.icon}
                  <span>${escapeHtml(item.cta)}</span>
                </a>
              </div>
            `;
          })
          .join('');

        return `
          <div class="flex flex-col justify-between rounded-3xl border border-outline-variant/25 bg-surface-container p-6 shadow-vibrant-card">
            <div>
              <span class="inline-block rounded-full bg-secondary-container/45 px-3 py-1 text-[11px] font-semibold text-secondary ring-1 ring-primary/25">
                ${escapeHtml(group.badge)}
              </span>
              <h3 class="mt-3 font-headline text-xl font-bold text-on-surface">${escapeHtml(group.unit)}</h3>
              <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant sm:text-sm">${escapeHtml(group.description)}</p>
            </div>
            <div class="mt-5 space-y-3">
              ${itemsHtml}
            </div>
          </div>
        `;
      }).join('');

      officialContactsGridEl.querySelectorAll('.copy-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          copyToClipboard(btn.dataset.copy);
        });
      });
    }

    function renderApp() {
      renderCategoryFilters();
      renderServices();
    }

    // =========================================================================
    // INTERACTIONS: SEARCH, SHORTCUTS, FAQ ACCORDION, CLIPBOARD & TOAST
    // =========================================================================

    let toastTimer = null;
    function showToast(message) {
      const toast = document.getElementById('toast');
      const toastMsg = document.getElementById('toastMessage');
      toastMsg.textContent = message;
      toast.classList.remove('opacity-0', 'translate-y-4');
      toast.classList.add('opacity-100', 'translate-y-0');

      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        toast.classList.remove('opacity-100', 'translate-y-0');
        toast.classList.add('opacity-0', 'translate-y-4');
      }, 2600);
    }

    async function copyToClipboard(text) {
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(text);
        } else {
          const tempInput = document.createElement('input');
          tempInput.value = text;
          document.body.appendChild(tempInput);
          tempInput.select();
          document.execCommand('copy');
          document.body.removeChild(tempInput);
        }
        showToast(`Disalin: ${text}`);
      } catch (err) {
        showToast('Gagal menyalin otomatis. Silakan salin manual.');
      }
    }

    function resetAllFilters() {
      state.activeCategory = 'Semua';
      state.searchQuery = '';
      searchInput.value = '';
      renderApp();
    }

    function openToeflSection() {
      const toeflCard = SERVICE_CARDS.find((c) => /toefl/i.test(c.title) || /toefl/i.test(c.id))
        || SERVICE_CARDS.find((c) => c.category === 'UPT Lab & Sertifikasi');

      if (toeflCard) {
        jumpToServiceCard(toeflCard.category, toeflCard.id);
      } else {
        state.activeCategory = 'UPT Lab & Sertifikasi';
        state.searchQuery = '';
        searchInput.value = '';
        renderApp();
        document.getElementById('layanan')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }

    function toggleFaq(button) {
      const item = button.closest('.faq-item');
      const content = item.querySelector('.faq-content');
      const icon = button.querySelector('.faq-icon');
      const isExpanded = !content.classList.contains('hidden');

      document.querySelectorAll('.faq-item').forEach((otherItem) => {
        if (otherItem !== item) {
          otherItem.querySelector('.faq-content').classList.add('hidden');
          otherItem.querySelector('.faq-content').classList.remove('block');
          const otherIcon = otherItem.querySelector('.faq-icon');
          otherIcon.classList.remove('rotate-180', 'text-tertiary');
          otherIcon.classList.add('text-outline');
        }
      });

      if (isExpanded) {
        content.classList.add('hidden');
        content.classList.remove('block');
        icon.classList.remove('rotate-180', 'text-tertiary');
        icon.classList.add('text-outline');
      } else {
        content.classList.remove('hidden');
        content.classList.add('block');
        icon.classList.add('rotate-180', 'text-tertiary');
        icon.classList.remove('text-outline');
      }
    }

    searchInput.addEventListener('input', (e) => {
      state.searchQuery = e.target.value;
      renderServices();
    });

    searchSubmitBtn?.addEventListener('click', () => {
      document.getElementById('layanan')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      if (!searchInput.value.trim()) searchInput.focus();
    });

    clearSearchBtn.addEventListener('click', () => {
      state.searchQuery = '';
      searchInput.value = '';
      searchInput.focus();
      renderServices();
    });

    resetAllBtn.addEventListener('click', resetAllFilters);
    emptyResetBtn.addEventListener('click', resetAllFilters);

    document.querySelectorAll('.quick-chip').forEach((chip) => {
      chip.addEventListener('click', () => {
        const keyword = chip.dataset.quickSearch || '';
        state.activeCategory = 'Semua';
        state.searchQuery = keyword;
        searchInput.value = keyword;
        renderApp();
        document.getElementById('layanan')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    navToeflShortcut?.addEventListener('click', openToeflSection);
    mobileToeflShortcut?.addEventListener('click', openToeflSection);

    focusSearchBtn?.addEventListener('click', () => {
      searchInput.focus();
      searchInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    document.addEventListener('keydown', (e) => {
      const activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
      const isTyping = activeTag === 'input' || activeTag === 'textarea';

      if ((e.key === '/' && !isTyping) || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k')) {
        e.preventDefault();
        searchInput.focus();
        searchInput.select();
      } else if (e.key === 'Escape' && document.activeElement === searchInput) {
        if (searchInput.value) {
          state.searchQuery = '';
          searchInput.value = '';
          renderServices();
        } else {
          searchInput.blur();
        }
      }
    });

    // Initial render
    renderBentoShortcuts();
    renderApp();
    renderOfficialContacts();
  </script>
</body>
</html>
