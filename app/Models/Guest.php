<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'registration_date',
    ];

    protected $casts = [
        'registration_date' => 'date',
    ];

    /**
     * Связь с бронированиями (1 гость -> много броней)
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}