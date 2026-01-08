<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable =[
        'title',
        'description',
        'location',
        'date',
        'price',
        'category_id'
    ];
    public function category()
    {
        return $this->belongsTo(Catigory::class);
    }
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
