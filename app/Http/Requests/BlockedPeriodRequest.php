<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlockedPeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'starts_at' => 'required|date|after_or_equal:now',
            'ends_at' => 'required|date|after:starts_at',
            'reason' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'starts_at.required' => 'Data rozpoczęcia jest wymagana.',
            'starts_at.after_or_equal' => 'Data rozpoczęcia musi być w przyszłości.',
            'ends_at.required' => 'Data zakończenia jest wymagana.',
            'ends_at.after' => 'Data zakończenia musi być po dacie rozpoczęcia.',
        ];
    }
}
