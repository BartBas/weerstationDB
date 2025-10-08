<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateWeatherDataRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hardware_id' => 'required|string|exists:weather_stations|max:255',
            'correction_timestamp' => 'required|integer',
            'data.*.humidity' => 'required|decimal:0,2',
            'data.*.temp' => 'required|decimal:0,2',
            'data.*.co2' => 'required|integer',
            'data.*.timestamp' => 'required|integer'
        ];
    }
}
