<!DOCTYPE html>
<html class="dark" lang="id">
<head>
  @include('partials.admin-tab-guard')
  @include('partials.vibrant-head', [
    'title' => ($service->exists ? 'Edit' : 'Tambah') . ' Tautan — Admin Portal UTDI',
  ])
</head>
<body class="min-h-screen bg-surface font-sans text-on-surface antialiased selection:bg-tertiary selection:text-on-tertiary">
  @include('partials.admin-header', ['maxWidth' => 'max-w-4xl'])

  <main class="mx-auto max-w-3xl px-4 py-8">
    <div class="rounded-3xl border border-outline-variant/25 bg-surface-container-low p-6 shadow-vibrant-card sm:p-8">
      <div class="mb-6 flex items-center justify-between border-b border-outline-variant/20 pb-5">
        <div>
          <span class="mb-1.5 inline-block rounded-full bg-secondary-container/45 px-3 py-0.5 text-[11px] font-bold uppercase tracking-wider text-primary">Formulir Layanan</span>
          <h1 class="font-headline text-xl font-extrabold text-on-surface sm:text-2xl">
            {{ $service->exists ? 'Edit Tautan Layanan' : 'Tambah Tautan Layanan Baru' }}
          </h1>
        </div>
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-on-surface-variant transition hover:text-tertiary">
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

      <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="space-y-5">
        @csrf
        @if ($service->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Unit / Kategori Utama *</label>
            @if (auth()->user()->isSuperAdmin())
              <select name="category_id" required class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25">
                @foreach ($categories as $cat)
                  <option value="{{ $cat->id }}" @selected(old('category_id', $service->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
              </select>
            @else
              <input type="hidden" name="category_id" value="{{ auth()->user()->category_id }}" />
              <div class="flex items-center justify-between rounded-2xl border border-outline-variant/35 bg-surface-container px-4 py-2.5 text-sm font-semibold text-on-surface">
                <span>{{ auth()->user()->category?->name }}</span>
                <span class="rounded-full bg-tertiary/15 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-tertiary">Terkunci Divisi</span>
              </div>
            @endif
          </div>

          <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Judul Kelompok Kartu *</label>
            <input
              type="text"
              name="card_title"
              list="cardTitleList"
              value="{{ old('card_title', $service->card_title) }}"
              required
              placeholder="Misal: Jadwal Kuliah & Akreditasi"
              class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            />
            <datalist id="cardTitleList">
              @foreach ($existingCardTitles as $title)
                <option value="{{ $title }}">
              @endforeach
            </datalist>
          </div>
        </div>

        <div>
          <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Subjudul Kartu (Keterangan Singkat Kelompok)</label>
          <input
            type="text"
            name="card_subtitle"
            list="cardSubtitleList"
            value="{{ old('card_subtitle', $service->card_subtitle) }}"
            placeholder="Misal: Informasi jadwal perkuliahan aktif serta dokumen sertifikat akreditasi"
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
          <datalist id="cardSubtitleList">
            @foreach ($existingCardSubtitles as $subtitle)
              <option value="{{ $subtitle }}">
            @endforeach
          </datalist>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
          <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Ikon Kartu</label>
            <select name="card_icon" class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25">
              @foreach (['book-open', 'calendar', 'clipboard-check', 'library', 'upload', 'cpu', 'shield-check', 'award'] as $ic)
                <option value="{{ $ic }}" @selected(old('card_icon', $service->card_icon) === $ic)>{{ $ic }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Lebar Kartu di Desktop</label>
            <select name="card_col_span" class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25">
              <option value="1" @selected(old('card_col_span', $service->card_col_span) == 1)>1 Kolom (Standar)</option>
              <option value="2" @selected(old('card_col_span', $service->card_col_span) == 2)>2 Kolom (Lebar Penuh)</option>
            </select>
          </div>

          <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Urutan Tampil</label>
            <input
              type="number"
              name="sort_order"
              value="{{ old('sort_order', $service->sort_order ?? 0) }}"
              class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            />
          </div>
        </div>

        <hr class="border-outline-variant/25" />

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
          <div class="sm:col-span-2">
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Nama Tautan Layanan *</label>
            <input
              type="text"
              name="name"
              value="{{ old('name', $service->name) }}"
              required
              class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            />
          </div>

          <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Jenis Tautan *</label>
            <select name="link_type" class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25">
              @foreach (['web' => 'Website', 'form' => 'Google Form', 'sheet' => 'Google Sheets', 'drive-folder' => 'Folder Drive', 'drive-file' => 'Dokumen Drive', 'whatsapp' => 'WhatsApp', 'email' => 'Email', 'instagram' => 'Instagram'] as $val => $lbl)
                <option value="{{ $val }}" @selected(old('link_type', $service->link_type) === $val)>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div>
          <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">URL Tujuan *</label>
          <input
            type="text"
            name="url"
            value="{{ old('url', $service->url) }}"
            required
            placeholder="https://..."
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
        </div>

        <div>
          <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Catatan / Keterangan Tautan</label>
          <input
            type="text"
            name="description"
            value="{{ old('description', $service->description) }}"
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
        </div>

        <div>
          <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-primary">Kata Kunci Pencarian (Keywords)</label>
          <input
            type="text"
            name="keywords"
            value="{{ old('keywords', $service->keywords) }}"
            placeholder="misal: toefl sertifikasi yudisium jadwal"
            class="w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-4 py-2.5 text-sm text-on-surface placeholder:text-outline focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
          />
        </div>

        <div class="grid grid-cols-1 gap-4 rounded-2xl border border-outline-variant/25 bg-surface-container p-4 sm:grid-cols-2">
          <div>
            <label for="published_at" class="block text-xs font-bold uppercase tracking-wide text-primary">
              Mulai Tayang <span class="font-normal text-outline">(Opsional)</span>
            </label>
            <input
              type="datetime-local"
              id="published_at"
              name="published_at"
              value="{{ old('published_at', isset($service) && $service->published_at ? $service->published_at->format('Y-m-d\TH:i') : '') }}"
              class="mt-1.5 w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-3.5 py-2 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            />
            <p class="mt-1 text-[11px] text-on-surface-variant">Kosongkan jika langsung tayang.</p>
            @error('published_at')
              <p class="mt-1 text-xs font-semibold text-error">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="expired_at" class="block text-xs font-bold uppercase tracking-wide text-primary">
              Selesai Tayang <span class="font-normal text-outline">(Opsional)</span>
            </label>
            <input
              type="datetime-local"
              id="expired_at"
              name="expired_at"
              value="{{ old('expired_at', isset($service) && $service->expired_at ? $service->expired_at->format('Y-m-d\TH:i') : '') }}"
              class="mt-1.5 w-full rounded-2xl border border-outline-variant/35 bg-surface-container-high px-3.5 py-2 text-sm text-on-surface focus:border-tertiary focus:outline-none focus:ring-2 focus:ring-tertiary/25"
            />
            <p class="mt-1 text-[11px] text-on-surface-variant">Kosongkan jika tayang tanpa batas waktu.</p>
            @error('expired_at')
              <p class="mt-1 text-xs font-semibold text-error">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-2">
          <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-tertiary">
            <input type="checkbox" name="is_student_only" value="1" @checked(old('is_student_only', $service->is_student_only)) class="h-4 w-4 rounded border-outline-variant bg-surface-container-high text-tertiary focus:ring-tertiary" />
            <span>Tandai "Wajib Akun Student"</span>
          </label>
          <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-on-surface">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true)) class="h-4 w-4 rounded border-outline-variant bg-surface-container-high text-primary focus:ring-primary" />
            <span>Tampilkan di Portal (Aktif)</span>
          </label>
        </div>

        <div class="flex justify-end gap-3 pt-4">
          <a href="{{ route('admin.services.index') }}" class="rounded-full border border-outline-variant/35 bg-surface-container-high px-6 py-2.5 text-sm font-semibold text-on-surface-variant transition hover:text-on-surface">Batal</a>
          <button type="submit" class="rounded-full bg-tertiary px-6 py-2.5 text-sm font-bold text-on-tertiary shadow-[0_4px_16px_rgba(255,185,95,0.25)] transition hover:bg-tertiary-fixed">Simpan Layanan</button>
        </div>
      </form>
    </div>
  </main>
</body>
</html>
