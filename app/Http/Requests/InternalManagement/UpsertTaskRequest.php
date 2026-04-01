<?php

namespace App\Http\Requests\InternalManagement;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertTaskRequest extends FormRequest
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
            'status' => ['required', Rule::in(Task::statuses())],
            'priority' => ['required', Rule::in(Task::priorities())],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'assigned_to' => ['nullable', 'string', 'max:255'],
            'estimated_days' => ['nullable', 'numeric', 'gte:0'],
            'progress' => ['nullable', 'integer', 'between:0,100'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
