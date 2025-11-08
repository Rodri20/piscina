<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['time_slot_id','user_id','main_name','main_dni','main_email','main_phone','guests_count','total_amount','status','niubiz_order_id','niubiz_token'];

    public function timeSlot() { return $this->belongsTo(TimeSlot::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function guests() { return $this->hasMany(BookingGuest::class); }
    public function payments() { return $this->hasMany(Payment::class); }
}
