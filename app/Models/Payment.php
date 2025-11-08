<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['booking_id','provider','transaction_id','amount','status','raw_response'];
    protected $casts = ['raw_response' => 'array'];
    public function booking(){ return $this->belongsTo(Booking::class); }
}
