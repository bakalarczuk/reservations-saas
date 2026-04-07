<?php

namespace App\Http\Requests;

use App\Models\Restaurant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RestaurantUpdateRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('restaurants')->ignore($restaurant->id)],
            'description' => 'nullable|string|max:1000',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^[0-9\s\+\-]{9,15}$/'],
            'email' => 'required|email|max:255',
            'timezone' => 'required|string|timezone',
            'reservation_duration' => 'required|integer|min:15|max:480',
            'slot_interval' => 'required|integer|min:5|max:120',
            'max_party_size' => 'required|integer|min:1|max:100',
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'accent_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'text_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'widget_heading' => 'nullable|string|max:100',
            'hide_platform_branding' => 'boolean',
            'custom_branding_text' => 'nullable|string|max:100',
        ];
    }
}
