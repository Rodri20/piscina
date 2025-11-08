<?php
namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTimeSlotRequest;
use App\Models\TimeSlot;

class TimeSlotController extends Controller
{
    public function index(){ return TimeSlot::with('serviceType')->orderBy('date')->get(); }

    public function store(StoreTimeSlotRequest $r){
        $data = $r->validated();
        $data['available_capacity'] = $data['max_capacity'];
        $slot = TimeSlot::create($data);
        return response()->json($slot, 201);
    }

    public function show(TimeSlot $time_slot){ return $time_slot->load('serviceType'); }

    public function update(StoreTimeSlotRequest $r, TimeSlot $time_slot){
        $data = $r->validated();
        // if max_capacity changes, adjust available_capacity accordingly (simple approach)
        if(isset($data['max_capacity'])){
            $diff = $data['max_capacity'] - $time_slot->max_capacity;
            $data['available_capacity'] = max(0, $time_slot->available_capacity + $diff);
        }
        $time_slot->update($data);
        return response()->json($time_slot);
    }

    public function destroy(TimeSlot $time_slot){
        $time_slot->delete();
        return response()->json(null,204);
    }
}
