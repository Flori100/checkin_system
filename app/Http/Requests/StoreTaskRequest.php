<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\TaskStatus;
use App\TaskPriority;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'project_id' => 'required|exists:projects,id',
            'due_date' => 'nullable|date|after_or_equal:today',
            'assigned_to' => 'required|exists:users,id',
            'status' => 'required|in:' . implode(',', [
                TaskStatus::To_do->value,
                TaskStatus::In_progress->value,
                TaskStatus::Completed->value,
            ]),
            'priority' => 'nullable|in:' . implode(',', [
                TaskPriority::Low->value,
                TaskPriority::Medium->value,
                TaskPriority::High->value,
                TaskPriority::Urgent->value,
            ]),
            'subtasks' => 'nullable|array',
            'subtasks.*' => 'required|string|min:1'
        ];
    }
}
