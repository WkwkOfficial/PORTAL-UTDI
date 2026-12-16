<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreServiceRequest;
use App\Http\Requests\Api\UpdateServiceRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ServiceResource;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Service::class);

        $user = $request->user();
        $status = (string) $request->input('status', 'active');

        $query = Service::with('category')
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->orderBy('id');
        $trashedQuery = Service::onlyTrashed();

        if (! $user->isSuperAdmin()) {
            $query->where('category_id', $user->category_id);
            $trashedQuery->where('category_id', $user->category_id);
        } elseif ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
            $trashedQuery->where('category_id', $request->input('category_id'));
        }

        if ($status === 'trashed') {
            $query->onlyTrashed();
        }

        if ($request->filled('q')) {
            $term = (string) $request->input('q');

            $query->where(function ($sub) use ($term) {
                $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('card_title', 'like', "%{$term}%")
                    ->orWhere('keywords', 'like', "%{$term}%");
            });
        }

        return ServiceResource::collection($query->get())->additional([
            'meta' => [
                'status' => $status,
                'trashed_count' => $trashedQuery->count(),
            ],
        ]);
    }

    public function meta(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Service::class);

        $user = $request->user();
        $categories = $user->isSuperAdmin()
            ? Category::orderBy('id')->get()
            : Category::whereKey($user->category_id)->get();

        $titleQuery = Service::whereNotNull('card_title');
        $subtitleQuery = Service::whereNotNull('card_subtitle')->where('card_subtitle', '!=', '');

        if (! $user->isSuperAdmin()) {
            $titleQuery->where('category_id', $user->category_id);
            $subtitleQuery->where('category_id', $user->category_id);
        }

        return response()->json([
            'data' => [
                'categories' => CategoryResource::collection($categories)->resolve(),
                'existing_card_titles' => $titleQuery->distinct()->orderBy('card_title')->pluck('card_title')->values(),
                'existing_card_subtitles' => $subtitleQuery->distinct()->orderBy('card_subtitle')->pluck('card_subtitle')->values(),
                'link_types' => [
                    ['value' => 'web', 'label' => 'Website'],
                    ['value' => 'form', 'label' => 'Google Form'],
                    ['value' => 'sheet', 'label' => 'Google Sheets'],
                    ['value' => 'drive-folder', 'label' => 'Folder Drive'],
                    ['value' => 'drive-file', 'label' => 'Dokumen Drive'],
                    ['value' => 'whatsapp', 'label' => 'WhatsApp'],
                    ['value' => 'email', 'label' => 'Email'],
                    ['value' => 'instagram', 'label' => 'Instagram'],
                ],
            ],
        ]);
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::create($this->payload($request));

        return (new ServiceResource($service->load('category')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Service $service): ServiceResource
    {
        $this->authorize('view', $service);

        return new ServiceResource($service->loadMissing('category'));
    }

    public function update(UpdateServiceRequest $request, Service $service): ServiceResource
    {
        $service->update($this->payload($request));

        return new ServiceResource($service->load('category'));
    }

    public function destroy(Service $service): JsonResponse
    {
        $this->authorize('delete', $service);

        $service->delete();

        return response()->json(['message' => 'Tautan layanan berhasil dihapus.']);
    }

    public function restore(Service $service): JsonResponse
    {
        $this->authorize('restore', $service);

        $service->restore();

        return response()->json([
            'message' => 'Tautan layanan berhasil dipulihkan.',
            'data' => new ServiceResource($service->load('category')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(StoreServiceRequest|UpdateServiceRequest $request): array
    {
        $validated = $request->validated();

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_student_only'] = $request->boolean('is_student_only');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
