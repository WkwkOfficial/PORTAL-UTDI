<!DOCTYPE html>
<html class="dark" lang="id">
<head>
  @include('partials.admin-tab-guard')
  @include('partials.vibrant-head', [
    'title' => 'Kelola Akun Divisi — Admin Portal UTDI',
  ])
</head>
<body class="min-h-screen bg-surface font-sans text-on-surface antialiased selection:bg-tertiary selection:text-on-tertiary">
  @include('partials.admin-header', ['showIndexLinks' => true, 'maxWidth' => 'max-w-7xl'])

  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
      <div>
        <span class="mb-2 inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-primary">
          Manajemen Akses
        </span>
        <h1 class="font-headline text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Daftar Akun Admin &amp; Divisi</h1>
        <p class="mt-1 text-xs text-on-surface-variant sm:text-sm">Tambah akun pengelola untuk setiap divisi agar hak akses layanan terpisah sesuai unitnya.</p>
      </div>

      <a href="{{ route('admin.users.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-tertiary px-5 py-2.5 text-sm font-bold text-on-tertiary shadow-[0_4px_18px_rgba(255,185,95,0.25)] transition hover:bg-tertiary-fixed">
        <span class="material-symbols-outlined text-[18px]">person_add</span>
        <span>Tambah Akun Divisi</span>
      </a>
    </div>

    @if (session('success'))
      <div class="mb-5 flex items-center gap-2.5 rounded-2xl border border-emerald-400/35 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-200">
        <span class="material-symbols-outlined text-[18px] text-emerald-300">check_circle</span>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if (session('error'))
      <div class="mb-5 flex items-center gap-2.5 rounded-2xl border border-error/35 bg-error-container/60 px-4 py-3 text-sm font-medium text-on-error-container">
        <span class="material-symbols-outlined text-[18px] text-error">error</span>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    <!-- Search & Division Filter Bar -->
    <form method="GET" class="mb-6 flex flex-col gap-3 rounded-3xl border border-outline-variant/25 bg-surface-container-low p-4 shadow-vibrant-card sm:flex-row">
      <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari nama atau email akun..."
        class="flex-1 rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
      />
      <select
        name="division"
        class="rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
      >
        <option value="">Semua Peran &amp; Divisi</option>
        <option value="super_admin" @selected(request('division') === 'super_admin')>Super Admin (Semua Divisi)</option>
        @foreach ($categories as $cat)
          <option value="{{ $cat->id }}" @selected(request('division') == (string) $cat->id)>Divisi: {{ $cat->name }}</option>
        @endforeach
      </select>
      <button type="submit" class="rounded-full bg-primary px-5 py-2.5 text-sm font-bold text-on-primary transition hover:bg-primary-fixed">Filter</button>
      @if (request()->hasAny(['q', 'division']))
        <a href="{{ route('admin.users.index') }}" class="rounded-full border border-outline-variant/30 bg-surface-container-high px-5 py-2.5 text-center text-sm font-semibold text-on-surface-variant transition hover:text-on-surface">Reset</a>
      @endif
    </form>

    <!-- Accounts Table -->
    <div class="overflow-x-auto rounded-3xl border border-outline-variant/25 bg-surface-container-low shadow-vibrant-card">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-outline-variant/25 bg-surface-container-high text-xs uppercase tracking-wider text-primary">
          <tr>
            <th class="px-5 py-4">Nama Pengelola</th>
            <th class="px-5 py-4">Email Login</th>
            <th class="px-5 py-4">Peran &amp; Akses Divisi</th>
            <th class="px-5 py-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/20">
          @forelse ($accounts as $acc)
            <tr class="transition-colors hover:bg-surface-container">
              <td class="px-5 py-4">
                <span class="font-bold text-on-surface">{{ $acc->name }}</span>
                @if ($acc->id === auth()->id())
                  <span class="ml-2 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[10px] font-bold uppercase text-emerald-200 ring-1 ring-emerald-400/35">Sedang Login</span>
                @endif
              </td>
              <td class="px-5 py-4 font-mono text-xs text-on-surface-variant">{{ $acc->email }}</td>
              <td class="px-5 py-4">
                @if ($acc->isSuperAdmin())
                  <span class="inline-flex items-center gap-1 rounded-full bg-tertiary/15 px-3 py-0.5 text-xs font-bold text-tertiary ring-1 ring-tertiary/35">
                    Super Admin • Semua Divisi
                  </span>
                @elseif ($acc->category)
                  <span class="inline-flex items-center gap-1 rounded-full bg-secondary-container/45 px-3 py-0.5 text-xs font-semibold text-primary ring-1 ring-primary/25">
                    Divisi: {{ $acc->category->name }}
                  </span>
                @else
                  <span class="inline-flex items-center gap-1 rounded-full bg-[#ef4444]/20 px-3 py-0.5 text-xs font-bold text-[#fca5a5] ring-1 ring-[#ef4444]/35">
                    Belum Terhubung Divisi
                  </span>
                @endif
              </td>
              <td class="space-x-2 whitespace-nowrap px-5 py-4 text-right">
                <a href="{{ route('admin.users.edit', $acc) }}" class="inline-block rounded-full bg-tertiary/15 px-3.5 py-1.5 text-xs font-bold text-tertiary ring-1 ring-tertiary/35 transition hover:bg-tertiary hover:text-on-tertiary">Edit</a>
                @if ($acc->id !== auth()->id())
                  <form method="POST" action="{{ route('admin.users.destroy', $acc) }}" class="inline" data-account-name="{{ $acc->name }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="openDeleteUserModal(this.closest('form'))" class="rounded-full bg-[#ef4444]/15 px-3.5 py-1.5 text-xs font-bold text-[#fca5a5] ring-1 ring-[#ef4444]/35 transition hover:bg-[#ef4444] hover:text-white">Hapus</button>
                  </form>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-5 py-10 text-center text-on-surface-variant">
                Belum ada akun yang cocok dengan filter.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>

  <div id="deleteUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm transition-opacity">
    <div class="w-full max-w-md rounded-3xl border border-outline-variant/30 bg-surface-container p-6 shadow-2xl">
      <div class="flex items-start gap-4">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#ef4444]/20 text-[#fca5a5]">
          <span class="material-symbols-outlined text-[24px]">warning</span>
        </div>
        <div class="flex-1">
          <h3 class="font-headline text-base font-bold text-on-surface">Hapus Akun Admin?</h3>
          <p id="deleteUserDescription" class="mt-1.5 text-sm leading-relaxed text-on-surface-variant"></p>
        </div>
      </div>

      <div class="mt-6 flex items-center justify-end gap-2.5">
        <button type="button" onclick="closeDeleteUserModal()" class="rounded-full border border-outline-variant/35 bg-surface-container-high px-4 py-2 text-xs font-bold text-on-surface transition hover:bg-surface-container-highest">
          Batal
        </button>
        <button type="button" id="confirmDeleteUserBtn" class="rounded-full bg-[#ef4444] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#dc2626]">
          Ya, Hapus Akun
        </button>
      </div>
    </div>
  </div>

  <script>
    let activeUserForm = null;
    const deleteUserModal = document.getElementById('deleteUserModal');
    const deleteUserDescription = document.getElementById('deleteUserDescription');
    const confirmDeleteUserBtn = document.getElementById('confirmDeleteUserBtn');

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function openDeleteUserModal(form) {
      activeUserForm = form;
      const safeName = escapeHtml(form.dataset.accountName || '');
      deleteUserDescription.innerHTML = `Akun <span class="font-bold text-on-surface">"${safeName}"</span> akan dihapus permanen dan tidak lagi bisa masuk ke panel admin.`;
      deleteUserModal.classList.remove('hidden');
      deleteUserModal.classList.add('flex');
    }

    function closeDeleteUserModal() {
      activeUserForm = null;
      deleteUserModal.classList.add('hidden');
      deleteUserModal.classList.remove('flex');
    }

    confirmDeleteUserBtn.addEventListener('click', () => {
      if (activeUserForm) activeUserForm.submit();
    });

    deleteUserModal.addEventListener('click', (e) => {
      if (e.target === deleteUserModal) closeDeleteUserModal();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !deleteUserModal.classList.contains('hidden')) {
        closeDeleteUserModal();
      }
    });
  </script>
</body>
</html>
