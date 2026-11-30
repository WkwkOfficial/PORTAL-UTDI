<!DOCTYPE html>
<html class="dark" lang="id">
<head>
  @include('partials.admin-tab-guard')
  @include('partials.vibrant-head', [
    'title' => 'Ganti Password Admin — Portal UTDI',
  ])
</head>
<body class="min-h-screen bg-surface font-sans text-on-surface antialiased selection:bg-tertiary selection:text-on-tertiary">
  @include('partials.admin-header', ['maxWidth' => 'max-w-4xl'])

  <main class="mx-auto max-w-xl px-4 py-10">
    <div class="mb-6">
      <span class="mb-2 inline-block rounded-full bg-secondary-container/45 px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-primary">Keamanan Akun</span>
      <h1 class="font-headline text-2xl font-extrabold text-on-surface">Pengaturan Keamanan Admin</h1>
      <p class="mt-1 text-xs text-on-surface-variant sm:text-sm">Perbarui kata sandi akun pengelola Portal UTDI</p>
    </div>

    @if (session('status'))
      <div class="mb-5 flex items-center gap-2.5 rounded-2xl border border-emerald-400/35 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-200">
        <span class="material-symbols-outlined text-[18px] text-emerald-300">check_circle</span>
        <span>{{ session('status') }}</span>
      </div>
    @endif

    <div class="rounded-3xl border border-outline-variant/25 bg-surface-container-low p-6 shadow-vibrant-card sm:p-8">
      <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
          <label for="current_password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Password Saat Ini</label>
          <input
            type="password"
            id="current_password"
            name="current_password"
            required
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
          @error('current_password')
            <p class="mt-1.5 text-xs font-medium text-error">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Password Baru</label>
          <input
            type="password"
            id="password"
            name="password"
            required
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
          @error('password')
            <p class="mt-1.5 text-xs font-medium text-error">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label for="password_confirmation" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Konfirmasi Password Baru</label>
          <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
        </div>

        <div class="pt-3">
          <button type="submit" class="w-full rounded-full bg-tertiary px-5 py-3 text-sm font-bold text-on-tertiary shadow-[0_4px_16px_rgba(255,185,95,0.25)] transition hover:bg-tertiary-fixed">
            Simpan Password Baru
          </button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
