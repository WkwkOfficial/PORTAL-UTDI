<!DOCTYPE html>
<html class="dark" lang="id">
<head>
  @include('partials.vibrant-head', [
    'title' => 'Login Admin — Portal UTDI',
  ])
</head>
<body class="relative flex min-h-screen items-center justify-center overflow-hidden bg-surface p-4 font-sans text-on-surface antialiased selection:bg-tertiary selection:text-on-tertiary">
  <!-- Ambient Background Glows -->
  <div class="pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-primary/10 blur-3xl"></div>
  <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-tertiary/10 blur-3xl"></div>

  <div class="relative z-10 w-full max-w-md rounded-3xl border border-outline-variant/25 bg-surface-container-low p-7 shadow-vibrant-glow sm:p-9">
    <div class="mb-7 text-center">
      <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-outline-variant/25 bg-surface-container px-3.5 py-1.5">
        <span class="h-2 w-2 rounded-full bg-tertiary"></span>
        <span class="text-[11px] font-bold uppercase tracking-wider text-tertiary">Halaman Pengelola Portal</span>
      </div>
      <h1 class="font-headline text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Login Admin UTDI</h1>
      <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant sm:text-sm">
        Masuk dengan akun divisi atau super admin untuk mengelola tautan layanan mahasiswa
      </p>
    </div>

    @if ($errors->any())
      <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-error/35 bg-error-container/60 p-3.5 text-xs font-medium text-on-error-container">
        <span class="material-symbols-outlined text-[18px] text-error">error</span>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
      @csrf
      <div>
        <label for="email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Email Admin</label>
        <input
          id="email"
          type="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="contoh: akademik@utdi.ac.id / admin@utdi.ac.id"
          required
          autofocus
          class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-3 text-sm text-on-surface placeholder:text-outline transition focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/30"
        />
      </div>

      <div>
        <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Password</label>
        <input
          id="password"
          type="password"
          name="password"
          required
          class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-3 text-sm text-on-surface placeholder:text-outline transition focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/30"
        />
      </div>

      <div class="flex items-center justify-between pt-1 text-xs">
        <label class="inline-flex cursor-pointer items-center gap-2 text-on-surface-variant hover:text-on-surface">
          <input type="checkbox" name="remember" class="h-4 w-4 rounded border-outline-variant bg-surface-container-high text-tertiary focus:ring-tertiary" />
          <span>Ingat sesi saya</span>
        </label>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-semibold text-primary transition hover:text-tertiary">
          <span class="material-symbols-outlined text-[15px]">arrow_back</span>
          <span>Kembali ke Portal</span>
        </a>
      </div>

      <button
        type="submit"
        class="mt-2 flex w-full items-center justify-center gap-2 rounded-full bg-tertiary py-3 text-sm font-bold text-on-tertiary shadow-[0_6px_20px_rgba(255,185,95,0.25)] transition hover:bg-tertiary-fixed"
      >
        <span class="material-symbols-outlined text-[18px]">lock_open</span>
        <span>Masuk Dashboard Admin</span>
      </button>
    </form>
  </div>

  <script>
    document.querySelector('form')?.addEventListener('submit', () => {
      sessionStorage.setItem('utdi_admin_tab_active', '1');
    });
  </script>
</body>
</html>
