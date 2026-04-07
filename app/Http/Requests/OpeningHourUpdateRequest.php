<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpeningHourUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hours' => 'required|array|size:7',
            'hours.*.day_of_week' => 'required|integer|min:0|max:6',
            'hours.*.open_time' => 'required_if:hours.*.is_closed,false|date_format:H:i',
            'hours.*.close_time' => 'required_if:hours.*.is_closed,false|date_format:H:i|after:hours.*.open_time',
            'hours.*.is_closed' => 'required|boolean',
        ];
    }
}
