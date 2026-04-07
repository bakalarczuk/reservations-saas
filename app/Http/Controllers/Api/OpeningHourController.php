<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpeningHourUpdateRequest;
use App\Http\Resources\OpeningHourResource;
use Illuminate\Http\Request;

class OpeningHourController extends Controller
{
    public function index(Request $request)
    {
        $hours = $request->user()->restaurant->openingHours()->orderBy('day_of_week')->get();

        return OpeningHourResource::collection($hours);
    }

    public function update(OpeningHourUpdateRequest $request)
    {
        $restaurant = $request->user()->restaurant;

        foreach ($request->hours as $hourData) {
            $restaurant->openingHours()->updateOrCreate(
                ['day_of_week' => $hourData['day_of_week']],
                [
                    'open_time' => $hourData['is_closed'] ? '00:00' : $hourData['open_time'],
                    'close_time' => $hourData['is_closed'] ? '00:00' : $hourData['close_time'],
                    'is_closed' => $hourData['is_closed'],
                ],
            );
        }

        $hours = $restaurant->openingHours()->orderBy('day_of_week')->get();

        return OpeningHourResource::collection($hours);
    }
}
