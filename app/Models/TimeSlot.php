<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $fillable = ['date','start_time','end_time','max_capacity','available_capacity','service_type_id','status'];

    protected $casts = [
        'date' => 'date',
        'start_time' => 'string',
        'end_time' => 'string',
    ];

    public function serviceType() {
        return $this->belongsTo(ServiceType::class);
    }

    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}
