<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateWeatherDataRequest;
use App\Http\Requests\GetWeatherDataRequest;
use App\Models\WeatherData;
use App\Models\WeatherStation;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeatherDataController extends Controller
{
    public function createWeatherData(CreateWeatherDataRequest $request): JsonResponse
    {
        $requestData = $request->validated();

        $correctionTime = $requestData['correction_timestamp'];

        $weatherStation = WeatherStation::query()->where('hardware_id', $requestData['hardware_id'])->get()->first();

        $currentDatetime = now('Europe/Amsterdam')->valueOf();

        $data = [];

        foreach($requestData['data'] as $values) {
            $timestamp = $currentDatetime - $correctionTime + $values['timestamp'];

            $data[] = [
                'weather_station_id' => $weatherStation->id,
                'timestamp' => Carbon::parse($timestamp / 1000)->toDateTimeString(),
                'co2' => $values['co2'],
                'humidity' => $values['humidity'],
                'temp' => $values['temp']
            ];
        }

        WeatherData::query()->insert($data);

        return response()->json(['succes']);
    }

    public function getWeatherData(GetWeatherDataRequest $request): JsonResponse
    {
        $user = $request->user();

        $data = $user->weatherStation()->with('weatherData')->get()->map(function ($station) {
            return [
                'name' => $station->name,
                'data' => $station->weatherData,
            ];
        });

        return response()->json($data);
    }
}
