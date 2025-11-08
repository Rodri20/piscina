<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    protected $fillable = ['name','description','price','status'];

    public function timeSlots() {
        return $this->hasMany(TimeSlot::class);
    }
}
