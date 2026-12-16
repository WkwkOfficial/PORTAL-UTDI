<?php

namespace App\Http\Resources;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Service */
class ServiceResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'card_title' => $this->card_title,
            'card_subtitle' => $this->card_subtitle,
            'card_icon' => $this->card_icon,
            'card_col_span' => (int) $this->card_col_span,
            'name' => $this->name,
            'description' => $this->description,
            'url' => $this->url,
            'link_type' => $this->link_type,
            'keywords' => $this->keywords,
            'is_active' => (bool) $this->is_active,
            'is_student_only' => (bool) $this->is_student_only,
            'sort_order' => (int) $this->sort_order,
            'published_at' => $this->published_at?->toIso8601String(),
            'expired_at' => $this->expired_at?->toIso8601String(),
            'schedule_status' => $this->schedule_status,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
        ];
    }
}
