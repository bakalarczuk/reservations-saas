<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $restaurant = $this->route('restaurant');

        return [
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'party_size' => 'required|integer|min:1|max:' . ($restaurant?->max_party_size ?? 20),
            'guest_name' => 'required|string|max:100',
            'guest_email' => 'required|email',
            'guest_phone' => ['required', 'string', 'regex:/^[0-9\s\+\-]{9,15}$/'],
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Proszę wybrać datę.',
            'date.after_or_equal' => 'Data musi być dzisiejsza lub przyszła.',
            'time.required' => 'Proszę wybrać godzinę.',
            'party_size.required' => 'Proszę podać liczbę osób.',
            'party_size.max' => 'Maksymalna liczba osób to :max.',
            'guest_name.required' => 'Proszę podać imię i nazwisko.',
            'guest_email.required' => 'Proszę podać adres email.',
            'guest_email.email' => 'Proszę podać poprawny adres email.',
            'guest_phone.required' => 'Proszę podać numer telefonu.',
            'guest_phone.regex' => 'Proszę podać poprawny numer telefonu.',
        ];
    }
}
