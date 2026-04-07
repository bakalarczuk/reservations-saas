<?php

namespace App\Http\Controllers;

use App\Http\Requests\OpeningHourUpdateRequest;
use Inertia\Inertia;

class OpeningHourController extends Controller
{
    use \App\Http\Traits\ResolvesRestaurant;
    public function index()
    {
        $restaurant = $this->currentRestaurant();

        $hours = $restaurant->openingHours()->orderBy('day_of_week')->get();

        // Jeśli brak – stwórz domyślne wpisy dla 7 dni
        if ($hours->isEmpty()) {
            $days = [];
            for ($i = 0; $i <= 6; $i++) {
                $days[] = $restaurant->openingHours()->create([
                    'day_of_week' => $i,
                    'open_time' => '10:00',
                    'close_time' => '22:00',
                    'is_closed' => false,
                ]);
            }
            $hours = collect($days);
        }

        return Inertia::render('OpeningHours/Index', [
            'hours' => $hours,
        ]);
    }

    public function update(OpeningHourUpdateRequest $request)
    {
        $restaurant = $this->currentRestaurant();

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

        return redirect()->route('opening-hours.index')
            ->with('success', 'Godziny otwarcia zostały zaktualizowane.');
    }
}
