<?php

namespace App\Http\Requests\InternalManagement;

use App\Models\FinancialCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertFinancialCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('financial_categories', 'slug')
                    ->ignore($categoryId)
                    ->where(fn ($query) => $query->where('type', $this->input('type'))),
            ],
            'type' => ['required', Rule::in(FinancialCategory::types())],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
