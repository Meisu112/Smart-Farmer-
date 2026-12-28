<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class WeatherController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();

        // လက်ရှိ Farmer ပိုင် Farm များကိုသာ ယူမည်
        $farms = $user->farms()
            ->orderBy('farm_name')
            ->get();

        $selectedFarm = $farms->firstWhere(
            'id',
            (int) $request->query('farm_id')
        ) ?? $farms->first();

        $weather = null;
        $forecast = [];
        $error = null;
        $locationName = null;

        if ($farms->isEmpty()) {
            $error = 'ရာသီဥတုကြည့်ရန် လယ်ယာတစ်ခု အရင်ထည့်သွင်းပေးပါ။';
        } elseif (blank($selectedFarm->location)) {
            $error = 'ရွေးချယ်ထားသော လယ်ယာတွင် တည်နေရာ မရှိသေးပါ။';
        } else {
            try {
                // Step 1: Farm Location ကို ရှာမည်
                $geoResponse = Http::timeout(15)
                    ->get('https://geocoding-api.open-meteo.com/v1/search', [
                        'name' => trim($selectedFarm->location),
                        'count' => 5,
                        'language' => 'en',
                        'countryCode' => 'MM',
                    ]);

                $geoResponse->throw();

                $geoResults = $geoResponse->json('results', []);

                if (empty($geoResults)) {
                    $error = 'လယ်ယာတည်နေရာကို ရှာမတွေ့ပါ။ Location ကို ပြန်စစ်ပေးပါ။';
                } else {
                    // ပထမဆုံး ရရှိသော Myanmar Location ကို အသုံးပြုမည်
                    $place = $geoResults[0];

                    $latitude = $place['latitude'];
                    $longitude = $place['longitude'];

                    $locationName = implode(', ', array_filter([
                        $place['name'] ?? null,
                        $place['admin3'] ?? null,
                        $place['admin1'] ?? null,
                    ]));

                    // Step 2: Weather Forecast ရယူမည်
                    $response = Http::timeout(15)->get(
                        'https://api.open-meteo.com/v1/forecast',
                        [
                            'latitude' => $latitude,
                            'longitude' => $longitude,

                            'current' => implode(',', [
                                'temperature_2m',
                                'relative_humidity_2m',
                                'apparent_temperature',
                                'is_day',
                                'precipitation',
                                'rain',
                                'weather_code',
                                'wind_speed_10m',
                            ]),

                            'daily' => implode(',', [
                                'weather_code',
                                'temperature_2m_max',
                                'temperature_2m_min',
                                'precipitation_probability_max',
                            ]),

                            'timezone' => 'Asia/Yangon',
                            'forecast_days' => 7,
                        ]
                    );

                    $response->throw();

                    $data = $response->json();

                    $weather = $data['current'] ?? null;

                    if (isset($data['daily']['time'])) {
                        foreach ($data['daily']['time'] as $index => $date) {
                            $forecast[] = [
                                'date' => $date,
                                'weather_code' => $data['daily']['weather_code'][$index] ?? null,
                                'temperature_max' => $data['daily']['temperature_2m_max'][$index] ?? null,
                                'temperature_min' => $data['daily']['temperature_2m_min'][$index] ?? null,
                                'rain_probability' => $data['daily']['precipitation_probability_max'][$index] ?? null,
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                report($e);

                $error = 'ရာသီဥတုအချက်အလက် ရယူ၍မရပါ။ အင်တာနက်ချိတ်ဆက်မှုကို စစ်ဆေးပြီး ထပ်မံကြိုးစားပါ။';
            }
        }

        return view('pages.weather.index', compact(
            'farms',
            'selectedFarm',
            'weather',
            'forecast',
            'locationName',
            'error'
        ));
    }
}
