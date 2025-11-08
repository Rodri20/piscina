<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(){ return true; }
    public function rules(){
        return [
            'time_slot_id' => 'required|exists:time_slots,id',
            'main_name' => 'required|string|max:255',
            'main_dni' => 'required|string|max:20',
            'main_email' => 'required|email|max:255',
            'main_phone' => 'nullable|string|max:30',
            'guests' => 'nullable|array',
            'guests.*.name' => 'required_with:guests|string|max:255',
            'guests.*.dni' => 'nullable|string|max:20',
            'guests.*.age' => 'nullable|integer|min:0',
        ];
    }
}
