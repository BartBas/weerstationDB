<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangeWeatherStationNameRequest;
use App\Http\Requests\CreateWeatherStationRequest;
use App\Models\WeatherStation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeatherStationController extends Controller
{
    public function nameList(Request $request): JsonResponse
    {
        return response()->json(WeatherStation::query()->where('user_id', $request->user()->id)->get());
    }

    public function changeWeatherStationName(ChangeWeatherStationNameRequest $request): JsonResponse
    {
        $data = $request->validated();

        $station = WeatherStation::query()->where('hardware_id', $data['hardware_id'])->get()->first();

        $station->name = $data['name'];
        $station->save();

        return response()->json(['name' => $station->name]);
    }

    public function createWeatherStation(CreateWeatherStationRequest $request): JsonResponse
    {
        $data = $request->validated();
        $newWeatherStation = WeatherStation::query()->create($data);

        return response()->json($newWeatherStation);
    }
}
