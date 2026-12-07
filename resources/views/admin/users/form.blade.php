<!DOCTYPE html>
<html class="dark" lang="id">
<head>
  @include('partials.admin-tab-guard')
  @include('partials.vibrant-head', [
    'title' => ($account->exists ? 'Edit' : 'Tambah') . ' Akun Divisi — Admin Portal UTDI',
  ])
</head>
<body class="min-h-screen bg-surface font-sans text-on-surface antialiased selection:bg-tertiary selection:text-on-tertiary">
  @include('partials.admin-header', ['maxWidth' => 'max-w-4xl'])

  <main class="mx-auto max-w-2xl px-4 py-8">
    <div class="rounded-3xl border border-outline-variant/25 bg-surface-container-low p-6 shadow-vibrant-card sm:p-8">
      <div class="mb-6 flex items-center justify-between border-b border-outline-variant/20 pb-5">
        <div>
          <span class="mb-1.5 inline-block rounded-full bg-secondary-container/45 px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-primary">Akun Pengelola</span>
          <h1 class="font-headline text-xl font-extrabold text-on-surface sm:text-2xl">
            {{ $account->exists ? 'Edit Akun Admin Divisi' : 'Tambah Akun Admin Divisi' }}
          </h1>
        </div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-on-surface-variant transition hover:text-tertiary">
          <span class="material-symbols-outlined text-[15px]">arrow_back</span>
          <span>Kembali</span>
        </a>
      </div>

      @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-error/35 bg-error-container/60 p-4 text-xs text-on-error-container">
          <ul class="list-disc space-y-1 pl-4">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ $account->exists ? route('admin.users.update', $account) : route('admin.users.store') }}" class="space-y-5">
        @csrf
        @if ($account->exists) @method('PUT') @endif

        <div>
          <label for="name" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Nama Pengelola *</label>
          <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name', $account->name) }}"
            required
            placeholder="Misal: Admin Akademik"
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
        </div>

        <div>
          <label for="email" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Email Login *</label>
          <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email', $account->email) }}"
            required
            placeholder="Misal: akademik@utdi.ac.id"
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="roleSelect" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Peran Akses *</label>
            <select
              id="roleSelect"
              name="role"
              required
              class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            >
              <option value="division_admin" @selected(old('role', $account->role ?? 'division_admin') === 'division_admin')>Admin Divisi (Akses Terbatas 1 Unit)</option>
              <option value="super_admin" @selected(old('role', $account->role) === 'super_admin')>Super Admin (Semua Divisi &amp; Kelola Akun)</option>
            </select>
          </div>

          <div id="divisionSelectWrap">
            <label for="categorySelect" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Divisi / Unit *</label>
            <select
              id="categorySelect"
              name="category_id"
              class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            >
              <option value="">-- Pilih Divisi --</option>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $account->category_id) == $cat->id)>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <hr class="border-outline-variant/25" />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">
              {{ $account->exists ? 'Password Baru (Opsional)' : 'Password *' }}
            </label>
            <input
              id="password"
              type="password"
              name="password"
              {{ $account->exists ? '' : 'required' }}
              placeholder="{{ $account->exists ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}"
              class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            />
          </div>

          <div>
            <label for="password_confirmation" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">
              {{ $account->exists ? 'Konfirmasi Password Baru' : 'Konfirmasi Password *' }}
            </label>
            <input
              id="password_confirmation"
              type="password"
              name="password_confirmation"
              {{ $account->exists ? '' : 'required' }}
              placeholder="Ulangi password"
              class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            />
          </div>
        </div>

        <div class="flex justify-end gap-3 pt-4">
          <a href="{{ route('admin.users.index') }}" class="rounded-full border border-outline-variant/35 bg-surface-container-high px-6 py-2.5 text-sm font-semibold text-on-surface-variant transition hover:text-on-surface">Batal</a>
          <button type="submit" class="rounded-full bg-tertiary px-6 py-2.5 text-sm font-bold text-on-tertiary shadow-[0_4px_16px_rgba(255,185,95,0.25)] transition hover:bg-tertiary-fixed">
            {{ $account->exists ? 'Simpan Perubahan' : 'Buat Akun Divisi' }}
          </button>
        </div>
      </form>
    </div>
  </main>

  <script>
    const roleSelect = document.getElementById('roleSelect');
    const divisionSelectWrap = document.getElementById('divisionSelectWrap');
    const categorySelect = document.getElementById('categorySelect');

    function syncDivisionField() {
      const isDivision = roleSelect.value === 'division_admin';
      divisionSelectWrap.classList.toggle('opacity-50', !isDivision);
      categorySelect.disabled = !isDivision;
      categorySelect.required = isDivision;
      if (!isDivision) {
        categorySelect.value = '';
      }
    }

    roleSelect.addEventListener('change', syncDivisionField);
    syncDivisionField();
  </script>
</body>
</html>
