@php
  $currentAdmin = auth()->user();
@endphp
<header class="sticky top-0 z-40 border-b border-outline-variant/20 bg-surface/90 backdrop-blur-xl">
  <div class="mx-auto flex {{ $maxWidth ?? 'max-w-7xl' }} flex-wrap items-center justify-between gap-3 px-4 py-3.5 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center gap-2.5">
      <a href="{{ route('admin.services.index') }}" class="flex items-center gap-2.5 py-1 transition-opacity hover:opacity-95">
        @include('partials.utdi-brand', [
          'logoClass' => 'h-9 w-9 sm:h-10 sm:w-10',
          'wordmarkClass' => 'h-5 sm:h-6',
        ])
        <span class="h-4 w-px bg-outline-variant/60"></span>
        <span class="rounded-full bg-tertiary px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-on-tertiary">Admin Portal</span>
      </a>
      @if ($currentAdmin)
        <span class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/25 bg-surface-container px-3 py-1 text-[11px] font-semibold text-primary">
          <span class="material-symbols-outlined text-[14px] text-tertiary">verified_user</span>
          <span>{{ $currentAdmin->divisionLabel() }}</span>
        </span>
      @endif
    </div>

    <div class="flex flex-wrap items-center gap-2 sm:gap-2.5">
      @if ($currentAdmin && $currentAdmin->isSuperAdmin())
        <a
          href="{{ route('admin.services.index') }}"
          class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('admin.services.*') ? 'bg-primary text-on-primary font-bold' : 'border border-outline-variant/25 bg-surface-container-low text-on-surface-variant hover:border-primary/40 hover:bg-surface-container-high hover:text-on-surface' }}"
        >
          <span class="material-symbols-outlined text-[15px]">link</span>
          <span>Tautan Layanan</span>
        </a>
        <a
          href="{{ route('admin.users.index') }}"
          class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-primary text-on-primary font-bold' : 'border border-outline-variant/25 bg-surface-container-low text-on-surface-variant hover:border-primary/40 hover:bg-surface-container-high hover:text-on-surface' }}"
        >
          <span class="material-symbols-outlined text-[15px]">group</span>
          <span>Akun Divisi</span>
        </a>
      @endif

      @if (!empty($showIndexLinks))
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/25 bg-surface-container-low px-3.5 py-1.5 text-xs font-semibold text-on-surface-variant transition hover:border-primary/40 hover:bg-surface-container-high hover:text-on-surface">
          <span>Kembali ke Portal</span>
          <span class="material-symbols-outlined text-[15px]">north_east</span>
        </a>
        <a href="{{ route('admin.password.edit') }}" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/25 bg-surface-container-low px-3.5 py-1.5 text-xs font-semibold text-on-surface-variant transition hover:border-tertiary/40 hover:bg-surface-container-high hover:text-tertiary">
          <span class="material-symbols-outlined text-[15px]">key</span>
          <span>Ganti Password</span>
        </a>
      @else
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/25 bg-surface-container-low px-3.5 py-1.5 text-xs font-semibold text-on-surface-variant transition hover:border-primary/40 hover:bg-surface-container-high hover:text-on-surface">
          <span class="material-symbols-outlined text-[15px]">arrow_back</span>
          <span>Kembali ke Layanan</span>
        </a>
      @endif
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="inline-flex items-center gap-1.5 rounded-full bg-error-container px-3.5 py-1.5 text-xs font-bold text-on-error-container transition hover:bg-[#b91c1c] hover:text-white">
          <span class="material-symbols-outlined text-[15px]">logout</span>
          <span>Keluar</span>
        </button>
      </form>
    </div>
  </div>
</header>
