<?php

namespace App\Http\Requests\InternalManagement;

use App\Models\Expense;
use App\Models\FinancialCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'expense_date' => ['required', 'date'],
            'financial_category_id' => [
                'required',
                Rule::exists('financial_categories', 'id')->where(fn ($query) => $query->where('type', FinancialCategory::TYPE_EXPENSE)),
            ],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'status' => ['required', Rule::in(Expense::statuses())],
            'notes' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'remove_attachment' => ['nullable', 'boolean'],
        ];
    }
}
