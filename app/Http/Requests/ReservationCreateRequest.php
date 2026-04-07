<?php

namespace App\Http\Requests;

use App\Models\Restaurant;
use Illuminate\Foundation\Http\FormRequest;

class ReservationCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $impersonatedId = session('impersonated_restaurant_id');
        $restaurant = ($impersonatedId && $this->user()->hasRole('super_admin'))
            ? Restaurant::find($impersonatedId)
            : $this->user()->restaurant;

        return [
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'party_size' => 'required|integer|min:1|max:' . $restaurant->max_party_size,
            'guest_name' => 'required|string|max:100',
            'guest_email' => 'required|email',
            'guest_phone' => ['required', 'string', 'regex:/^[0-9\s\+\-]{9,15}$/'],
            'notes' => 'nullable|string|max:500',
            'internal_notes' => 'nullable|string|max:500',
        ];
    }
}
