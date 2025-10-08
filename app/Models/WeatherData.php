<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeatherData extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'weather_station_id',
        'temp',
        'humidity',
        'co2',
        'timestamp'
    ];

    protected $hidden = [
        'id',
        'weather_station_id'
    ];

    public function WeatherStation(): BelongsTo
    {
        return $this->belongsTo(WeatherStation::class, 'weather_station_id');
    }
}
