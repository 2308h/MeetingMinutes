<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActionItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // checked in the controller via the policy
    }

    public function rules(): array
    {
        return [
            'task' => ['required', 'string', 'max:255'],
            'responsible_person' => ['required', 'string', 'max:255'],
            'deadline' => ['required', 'date'],
            'status' => ['nullable', Rule::in(['pending', 'completed'])],
        ];
    }
}
