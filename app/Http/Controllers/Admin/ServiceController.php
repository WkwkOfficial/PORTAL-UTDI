<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->ensureUserHasDivision($request);
        $categories = $this->accessibleCategories($user);
        $status = $request->input('status', 'active');

        $query = Service::with('category')->orderBy('category_id')->orderBy('sort_order')->orderBy('id');
        $trashedQuery = Service::onlyTrashed();

        if (! $user->isSuperAdmin()) {
            $query->where('category_id', $user->category_id);
            $trashedQuery->where('category_id', $user->category_id);
        } elseif ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($status === 'trashed') {
            $query->onlyTrashed();
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('card_title', 'like', "%{$q}%")
                    ->orWhere('keywords', 'like', "%{$q}%");
            });
        }

        $services = $query->get();
        $trashedCount = $trashedQuery->count();

        return view('admin.services.index', compact('services', 'categories', 'status', 'trashedCount'));
    }

    public function create(Request $request)
    {
        $user = $this->ensureUserHasDivision($request);

        return view('admin.services.form', array_merge(
            [
                'service' => new Service([
                    'category_id' => $user->isSuperAdmin() ? null : $user->category_id,
                    'is_active' => true,
                    'card_col_span' => 1,
                    'card_icon' => 'book-open',
                    'link_type' => 'web',
                ]),
            ],
            $this->loadFormOptions($user)
        ));
    }

    public function store(Request $request)
    {
        $user = $this->ensureUserHasDivision($request);

        if ($request->filled('category_id')) {
            $this->ensureCategoryAccess($request, (int) $request->input('category_id'));
        } elseif (! $user->isSuperAdmin()) {
            $request->merge(['category_id' => $user->category_id]);
        }

        $data = $this->validateService($request);
        $this->ensureCategoryAccess($request, (int) $data['category_id']);

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Tautan layanan berhasil ditambahkan.');
    }

    public function edit(Request $request, Service $service)
    {
        $this->ensureCategoryAccess($request, (int) $service->category_id);

        return view('admin.services.form', array_merge(
            ['service' => $service],
            $this->loadFormOptions($request->user())
        ));
    }

    public function update(Request $request, Service $service)
    {
        $this->ensureCategoryAccess($request, (int) $service->category_id);
        $user = $request->user();

        if ($request->filled('category_id')) {
            $this->ensureCategoryAccess($request, (int) $request->input('category_id'));
        } elseif (! $user->isSuperAdmin()) {
            $request->merge(['category_id' => $user->category_id]);
        }

        $data = $this->validateService($request);
        $this->ensureCategoryAccess($request, (int) $data['category_id']);

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Tautan layanan berhasil diperbarui.');
    }

    public function destroy(Request $request, Service $service)
    {
        $this->ensureCategoryAccess($request, (int) $service->category_id);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Tautan layanan berhasil dihapus.');
    }

    public function restore(Request $request, Service $service)
    {
        $this->ensureCategoryAccess($request, (int) $service->category_id);
        $service->restore();

        return redirect()->route('admin.services.index', ['status' => 'trashed'])
            ->with('success', 'Tautan layanan berhasil dipulihkan.');
    }

    private function ensureUserHasDivision(Request $request): User
    {
        $user = $request->user();

        if (! $user->isSuperAdmin() && $user->category_id === null) {
            abort(403, 'Akun Anda belum terhubung ke divisi mana pun.');
        }

        return $user;
    }

    private function ensureCategoryAccess(Request $request, ?int $categoryId): void
    {
        if (! $request->user()->canAccessCategory($categoryId)) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola layanan pada divisi ini.');
        }
    }

    private function accessibleCategories(User $user)
    {
        if ($user->isSuperAdmin()) {
            return Category::orderBy('id')->get();
        }

        return Category::whereKey($user->category_id)->get();
    }

    private function loadFormOptions(User $user): array
    {
        $categories = $this->accessibleCategories($user);

        $titleQuery = Service::whereNotNull('card_title');
        $subtitleQuery = Service::whereNotNull('card_subtitle')->where('card_subtitle', '!=', '');

        if (! $user->isSuperAdmin()) {
            $titleQuery->where('category_id', $user->category_id);
            $subtitleQuery->where('category_id', $user->category_id);
        }

        return [
            'categories' => $categories,
            'existingCardTitles' => $titleQuery->distinct()->orderBy('card_title')->pluck('card_title'),
            'existingCardSubtitles' => $subtitleQuery->distinct()->orderBy('card_subtitle')->pluck('card_subtitle'),
        ];
    }

    private function validateService(Request $request): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'card_title' => ['required', 'string', 'max:255'],
            'card_subtitle' => ['nullable', 'string', 'max:500'],
            'card_icon' => ['nullable', 'string', 'max:50'],
            'card_col_span' => ['required', 'integer', 'in:1,2'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'url' => ['required', 'string', 'max:1000'],
            'link_type' => ['required', 'string', 'max:50'],
            'keywords' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
            'published_at' => ['nullable', 'date'],
            'expired_at' => ['nullable', 'date', 'after:published_at'],
        ]);

        $validated['is_student_only'] = $request->boolean('is_student_only');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
