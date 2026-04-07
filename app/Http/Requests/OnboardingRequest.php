<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:restaurants,slug|alpha_dash',
            'description' => 'nullable|string|max:1000',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^[0-9\s\+\-]{9,15}$/'],
            'email' => 'required|email|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nazwa restauracji jest wymagana.',
            'slug.required' => 'Adres URL jest wymagany.',
            'slug.unique' => 'Ten adres URL jest już zajęty.',
            'slug.alpha_dash' => 'Adres URL może zawierać tylko litery, cyfry, myślniki i podkreślenia.',
            'address.required' => 'Adres jest wymagany.',
            'city.required' => 'Miasto jest wymagane.',
            'phone.required' => 'Numer telefonu jest wymagany.',
            'email.required' => 'Adres email jest wymagany.',
        ];
    }
}
