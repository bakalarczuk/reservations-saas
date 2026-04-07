<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1|max:50',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nazwa stolika jest wymagana.',
            'capacity.required' => 'Pojemność stolika jest wymagana.',
            'capacity.min' => 'Stolik musi mieć przynajmniej 1 miejsce.',
        ];
    }
}
