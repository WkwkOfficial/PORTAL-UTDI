<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnnouncementResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ServiceResource;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Service;
use App\Services\PortalPayload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PortalController extends Controller
{
    public function index(PortalPayload $portal): JsonResponse
    {
        $payload = $portal->build();

        return response()->json([
            'data' => [
                'categories' => $payload['categories']->values()->all(),
                'cards' => $payload['cards']->values()->all(),
                'announcements' => AnnouncementResource::collection($payload['announcements'])->resolve(),
                'meta' => [
                    'generated_at' => now()->toIso8601String(),
                    'total_cards' => $payload['cards']->count(),
                    'total_services' => $payload['cards']->sum(fn ($card) => $card['links']->count()),
                ],
            ],
        ]);
    }

    public function categories(): AnonymousResourceCollection
    {
        return CategoryResource::collection(Category::orderBy('id')->get());
    }

    public function services(Request $request): AnonymousResourceCollection
    {
        $services = Service::with('category')
            ->currentlyVisible()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = (string) $request->input('q');

                $query->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('card_title', 'like', "%{$term}%")
                        ->orWhere('keywords', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $category = (string) $request->input('category');

                $query->whereHas('category', function ($sub) use ($category) {
                    $sub->where('slug', $category)->orWhere('name', $category);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return ServiceResource::collection($services);
    }

    public function announcements(): AnonymousResourceCollection
    {
        $announcements = Announcement::with('category')
            ->where('is_active', true)
            ->latest('published_at')
            ->get();

        return AnnouncementResource::collection($announcements);
    }
}
