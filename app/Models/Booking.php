<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable =[
        'youth_name',
        'status',
        'activity_id'
    ];
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
