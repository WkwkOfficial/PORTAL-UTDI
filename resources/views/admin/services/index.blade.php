<!DOCTYPE html>
<html class="dark" lang="id">
<head>
  @include('partials.admin-tab-guard')
  @include('partials.vibrant-head', [
    'title' => 'Admin Portal UTDI',
  ])
</head>
<body class="min-h-screen bg-surface font-sans text-on-surface antialiased selection:bg-tertiary selection:text-on-tertiary">
  @include('partials.admin-header', ['showIndexLinks' => true, 'maxWidth' => 'max-w-7xl'])

  <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <!-- Title Row -->
    @php
      $currentAdmin = auth()->user();
      $isSuperAdmin = $currentAdmin && $currentAdmin->isSuperAdmin();
    @endphp
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
      <div>
        <div class="mb-2 flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/20 bg-surface-container px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-primary">
            Manajemen Tautan
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-full border border-tertiary/30 bg-tertiary/10 px-3 py-1 text-[11px] font-bold text-tertiary">
            {{ $currentAdmin?->divisionLabel() }}
          </span>
        </div>
        <h1 class="font-headline text-2xl font-extrabold tracking-tight text-on-surface sm:text-3xl">Daftar Tautan Layanan Mahasiswa</h1>
        <p class="mt-1 text-xs text-on-surface-variant sm:text-sm">
          {{ $isSuperAdmin ? 'Kelola tautan layanan seluruh unit/divisi, jadwal tayang, serta akun pengelola divisi.' : 'Tambah, ubah, jadwalkan, atau atur tautan layanan khusus untuk divisi ' . ($currentAdmin?->category?->name ?? '-') . '.' }}
        </p>
      </div>

      <a href="{{ route('admin.services.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-tertiary px-5 py-2.5 text-sm font-bold text-on-tertiary shadow-[0_4px_18px_rgba(255,185,95,0.25)] transition hover:bg-tertiary-fixed">
        <span class="material-symbols-outlined text-[18px]">add</span>
        <span>Tambah Tautan Layanan</span>
      </a>
    </div>

    @if (session('success'))
      <div class="mb-5 flex items-center gap-2.5 rounded-2xl border border-emerald-400/35 bg-emerald-500/15 px-4 py-3 text-sm font-medium text-emerald-200">
        <span class="material-symbols-outlined text-[18px] text-emerald-300">check_circle</span>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    <!-- Status Filter Pills -->
    <div class="mb-5 flex items-center gap-2.5">
      <a
        href="{{ route('admin.services.index', array_filter(['q' => request('q'), 'category_id' => request('category_id')])) }}"
        class="inline-flex items-center gap-2 rounded-full px-5 py-2 text-xs font-bold transition sm:text-sm {{ $status !== 'trashed' ? 'bg-tertiary text-on-tertiary shadow-[0_4px_16px_rgba(255,185,95,0.25)]' : 'border border-outline-variant/25 bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}"
      >
        Aktif
      </a>
      <a
        href="{{ route('admin.services.index', array_filter(['status' => 'trashed', 'q' => request('q'), 'category_id' => request('category_id')])) }}"
        class="inline-flex items-center gap-2 rounded-full px-5 py-2 text-xs font-bold transition sm:text-sm {{ $status === 'trashed' ? 'bg-[#ef4444] text-white shadow-sm' : 'border border-outline-variant/25 bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}"
      >
        Terhapus
        @if ($trashedCount > 0)
          <span class="rounded-full px-2 py-0.5 text-xs font-bold {{ $status === 'trashed' ? 'bg-white/20 text-white' : 'bg-[#ef4444]/20 text-[#fca5a5]' }}">{{ $trashedCount }}</span>
        @endif
      </a>
    </div>

    <!-- Search & Category Filter Bar -->
    <form method="GET" class="mb-6 flex flex-col gap-3 rounded-3xl border border-outline-variant/25 bg-surface-container-low p-4 shadow-vibrant-card sm:flex-row">
      @if ($status === 'trashed')
        <input type="hidden" name="status" value="trashed" />
      @endif
      <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari nama layanan atau kartu..."
        class="flex-1 rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
      />
      @if ($isSuperAdmin)
        <select
          name="category_id"
          class="rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
        >
          <option value="">Semua Unit / Kategori</option>
          @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
      @endif
      <button type="submit" class="rounded-full bg-primary px-5 py-2.5 text-sm font-bold text-on-primary transition hover:bg-primary-fixed">Filter</button>
      @if (request()->filled('q') || ($isSuperAdmin && request()->filled('category_id')))
        <a href="{{ route('admin.services.index', $status === 'trashed' ? ['status' => 'trashed'] : []) }}" class="rounded-full border border-outline-variant/30 bg-surface-container-high px-5 py-2.5 text-center text-sm font-semibold text-on-surface-variant transition hover:text-on-surface">Reset</a>
      @endif
    </form>

    <!-- Services Table -->
    <div class="overflow-x-auto rounded-3xl border border-outline-variant/25 bg-surface-container-low shadow-vibrant-card">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-outline-variant/25 bg-surface-container-high text-xs uppercase tracking-wider text-primary">
          <tr>
            <th class="px-5 py-4">Unit &amp; Kelompok Kartu</th>
            <th class="px-5 py-4">Nama Tautan Layanan</th>
            <th class="px-5 py-4">Tipe</th>
            <th class="px-5 py-4">Akses</th>
            <th class="px-5 py-4">Status</th>
            <th class="px-5 py-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/20">
          @forelse ($services as $item)
            <tr class="transition-colors hover:bg-surface-container">
              <td class="px-5 py-4">
                <span class="inline-block rounded-full bg-secondary-container/45 px-3 py-0.5 text-[11px] font-semibold text-primary ring-1 ring-primary/25">{{ $item->category->name }}</span>
                <p class="mt-1.5 text-xs font-semibold text-on-surface">{{ $item->card_title }}</p>
              </td>
              <td class="px-5 py-4">
                <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" class="font-bold text-on-surface transition hover:text-tertiary">{{ $item->name }} &nearr;</a>
                <p class="mt-0.5 line-clamp-1 text-xs text-on-surface-variant">{{ $item->description }}</p>
              </td>
              <td class="px-5 py-4 text-xs font-semibold uppercase text-secondary">{{ $item->link_type }}</td>
              <td class="px-5 py-4">
                @if ($item->is_student_only)
                  <span class="inline-flex items-center gap-1 rounded-full bg-tertiary/15 px-2.5 py-0.5 text-[11px] font-bold text-tertiary ring-1 ring-tertiary/35">Wajib Student</span>
                @else
                  <span class="text-xs text-on-surface-variant">Umum</span>
                @endif
              </td>
              <td class="px-5 py-4">
                @if ($item->trashed())
                  <span class="rounded-full bg-[#ef4444]/20 px-3 py-0.5 text-xs font-bold text-[#fca5a5] ring-1 ring-[#ef4444]/35">Terhapus</span>
                @elseif ($item->schedule_status === 'scheduled')
                  <span class="rounded-full bg-indigo-500/20 px-3 py-0.5 text-xs font-bold text-indigo-200 ring-1 ring-indigo-400/35">Terjadwal</span>
                  <p class="mt-1 text-[11px] text-on-surface-variant">Mulai {{ $item->published_at->format('d M Y H:i') }}</p>
                @elseif ($item->schedule_status === 'expired')
                  <span class="rounded-full bg-tertiary/20 px-3 py-0.5 text-xs font-bold text-tertiary ring-1 ring-tertiary/35">Kedaluwarsa</span>
                  <p class="mt-1 text-[11px] text-on-surface-variant">Selesai {{ $item->expired_at->format('d M Y H:i') }}</p>
                @elseif ($item->is_active)
                  <span class="rounded-full bg-emerald-500/20 px-3 py-0.5 text-xs font-bold text-emerald-200 ring-1 ring-emerald-400/35">Aktif</span>
                  @if ($item->expired_at)
                    <p class="mt-1 text-[11px] text-on-surface-variant">s/d {{ $item->expired_at->format('d M Y H:i') }}</p>
                  @endif
                @else
                  <span class="rounded-full bg-surface-container-highest px-3 py-0.5 text-xs font-bold text-on-surface-variant">Nonaktif</span>
                @endif
              </td>
              <td class="space-x-2 whitespace-nowrap px-5 py-4 text-right">
                @if ($item->trashed())
                  <form method="POST" action="{{ route('admin.services.restore', $item) }}" class="inline" data-service-name="{{ $item->name }}">
                    @csrf
                    @method('PATCH')
                    <button type="button" onclick="openConfirmModal(this.closest('form'), 'restore')" class="rounded-full bg-emerald-500/20 px-3.5 py-1.5 text-xs font-bold text-emerald-200 ring-1 ring-emerald-400/35 transition hover:bg-emerald-500 hover:text-white">Pulihkan</button>
                  </form>
                @else
                  <a href="{{ route('admin.services.edit', $item) }}" class="inline-block rounded-full bg-tertiary/15 px-3.5 py-1.5 text-xs font-bold text-tertiary ring-1 ring-tertiary/35 transition hover:bg-tertiary hover:text-on-tertiary">Edit</a>
                  <form method="POST" action="{{ route('admin.services.destroy', $item) }}" class="inline" data-service-name="{{ $item->name }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="openConfirmModal(this.closest('form'), 'delete')" class="rounded-full bg-[#ef4444]/15 px-3.5 py-1.5 text-xs font-bold text-[#fca5a5] ring-1 ring-[#ef4444]/35 transition hover:bg-[#ef4444] hover:text-white">Hapus</button>
                  </form>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-5 py-10 text-center text-on-surface-variant">
                {{ $status === 'trashed' ? 'Tidak ada tautan layanan yang terhapus.' : 'Belum ada data tautan layanan.' }}
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>

  <!-- Modal Konfirmasi Kustom (Hapus & Pulihkan) -->
  <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm transition-opacity">
    <div class="w-full max-w-md rounded-3xl border border-outline-variant/30 bg-surface-container p-6 shadow-2xl">
      <div class="flex items-start gap-4">
        <div id="modalIconWrap" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#ef4444]/20 text-[#fca5a5]">
          <svg id="iconDelete" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
          </svg>
          <svg id="iconRestore" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
          </svg>
        </div>
        <div class="flex-1">
          <h3 id="modalTitle" class="font-headline text-base font-bold text-on-surface">Konfirmasi</h3>
          <p id="modalDescription" class="mt-1.5 text-sm leading-relaxed text-on-surface-variant"></p>
        </div>
      </div>

      <div class="mt-6 flex items-center justify-end gap-2.5">
        <button type="button" onclick="closeConfirmModal()" class="rounded-full border border-outline-variant/35 bg-surface-container-high px-4 py-2 text-xs font-bold text-on-surface transition hover:bg-surface-container-highest">
          Batal
        </button>
        <button type="button" id="modalSubmitBtn" class="rounded-full px-5 py-2 text-xs font-bold text-white shadow-sm transition">
          Konfirmasi
        </button>
      </div>
    </div>
  </div>

  <script>
    let activeActionForm = null;
    const confirmModal = document.getElementById('confirmModal');
    const modalIconWrap = document.getElementById('modalIconWrap');
    const iconDelete = document.getElementById('iconDelete');
    const iconRestore = document.getElementById('iconRestore');
    const modalTitle = document.getElementById('modalTitle');
    const modalDescription = document.getElementById('modalDescription');
    const modalSubmitBtn = document.getElementById('modalSubmitBtn');

    function escapeHtml(str) {
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    function openConfirmModal(form, actionType) {
      activeActionForm = form;
      const safeName = escapeHtml(form.dataset.serviceName || '');

      if (actionType === 'restore') {
        modalIconWrap.className = 'flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-300';
        iconDelete.classList.add('hidden');
        iconRestore.classList.remove('hidden');
        modalTitle.textContent = 'Pulihkan Tautan Layanan?';
        modalDescription.innerHTML = `Layanan <span class="font-bold text-on-surface">"${safeName}"</span> akan dikembalikan ke daftar <span class="font-semibold text-emerald-300">Aktif</span> dan langsung tampil kembali di halaman utama portal.`;
        modalSubmitBtn.className = 'rounded-full bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow-sm hover:bg-emerald-500 transition';
        modalSubmitBtn.textContent = 'Ya, Pulihkan Layanan';
      } else {
        modalIconWrap.className = 'flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#ef4444]/20 text-[#fca5a5]';
        iconRestore.classList.add('hidden');
        iconDelete.classList.remove('hidden');
        modalTitle.textContent = 'Hapus Tautan Layanan?';
        modalDescription.innerHTML = `Layanan <span class="font-bold text-on-surface">"${safeName}"</span> akan dipindahkan ke tab <span class="font-semibold text-[#fca5a5]">Terhapus</span> dan disembunyikan dari halaman utama portal.`;
        modalSubmitBtn.className = 'rounded-full bg-[#ef4444] px-5 py-2 text-xs font-bold text-white shadow-sm hover:bg-[#dc2626] transition';
        modalSubmitBtn.textContent = 'Ya, Pindahkan ke Terhapus';
      }

      confirmModal.classList.remove('hidden');
      confirmModal.classList.add('flex');
    }

    function closeConfirmModal() {
      activeActionForm = null;
      confirmModal.classList.add('hidden');
      confirmModal.classList.remove('flex');
    }

    modalSubmitBtn.addEventListener('click', () => {
      if (activeActionForm) {
        activeActionForm.submit();
      }
    });

    confirmModal.addEventListener('click', (e) => {
      if (e.target === confirmModal) closeConfirmModal();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !confirmModal.classList.contains('hidden')) {
        closeConfirmModal();
      }
    });
  </script>
</body>
</html>
