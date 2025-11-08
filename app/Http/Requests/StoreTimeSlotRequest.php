<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTimeSlotRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i:s',
            'end_time'   => 'required|date_format:H:i:s|after:start_time',
            'max_capacity' => 'required|integer|min:1',
            'service_type_id' => 'required|exists:service_types,id',
            'status' => 'in:active,inactive'
        ];
    }
}
