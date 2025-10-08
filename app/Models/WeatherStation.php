<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WeatherStation extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'name',
        'hardware_id',
        'user_id'
    ];

    protected $hidden = [
        'id',
        'user_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function weatherData(): HasMany
    {
        return $this->hasMany(WeatherData::class, 'weather_station_id', 'id');
    }
}
