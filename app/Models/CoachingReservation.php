<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoachingReservation extends Model
{
    protected $guarded = ['id'];
    
    public function offer()
    {
        return $this->belongsTo(CoachingOffer::class);
    }
}
