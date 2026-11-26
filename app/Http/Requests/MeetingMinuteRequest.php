<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MeetingMinuteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership is checked in the controller via the policy
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'meeting_date' => ['required', 'date'],
            'meeting_time' => ['nullable', 'date_format:H:i'],
            'location' => ['required', 'string', 'max:255'],
            'chairperson' => ['required', 'string', 'max:255'],
            'secretary' => ['required', 'string', 'max:255'],
            'attendees' => ['required', 'string', 'max:5000'],
            'agenda' => ['required', 'string', 'max:10000'],
            'discussion' => ['required', 'string'],
            'decisions' => ['required', 'string'],
            'status' => ['nullable', Rule::in(['draft', 'final'])],
        ];
    }

    protected function prepareForValidation(): void
    {
        // <input type="time"> may send H:i:s on some browsers
        if ($this->filled('meeting_time')) {
            $this->merge(['meeting_time' => substr($this->input('meeting_time'), 0, 5)]);
        }
    }
}
