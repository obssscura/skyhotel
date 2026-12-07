<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'base_price', 'description'];

    public function rooms()
    {
        return $this->hasMany(Room::class, 'category_id');
    }
}