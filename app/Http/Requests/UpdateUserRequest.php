<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\UserRole;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
            'name' => 'required|min:3|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->route('id'))],
            'role' => ['required', Rule::in(array_column(UserRole::cases(), 'value'))],
            'team_id' => 'nullable|exists:teams,id',
            'leave_days_previous' => 'required|integer',
            'leave_days_current' => 'required|integer'
        ];
    }
}
