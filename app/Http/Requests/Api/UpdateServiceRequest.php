<?php

namespace App\Http\Requests\Api;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('service')) ?? false;
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if (! $user || $user->isSuperAdmin()) {
            return;
        }

        if ($this->filled('category_id') && (int) $this->input('category_id') !== (int) $user->category_id) {
            throw new AuthorizationException('Anda tidak memiliki akses untuk mengelola layanan pada divisi ini.');
        }

        $this->merge(['category_id' => $user->category_id]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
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
            'is_active' => ['sometimes', 'boolean'],
            'is_student_only' => ['sometimes', 'boolean'],
        ];
    }
}
