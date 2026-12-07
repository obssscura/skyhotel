<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_id', 'room_id', 'user_id', 
        'check_in_date', 'check_out_date', 'status', 'total_price'
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
    ];

    // Связи
    public function guest(): BelongsTo { return $this->belongsTo(Guest::class); }
    public function room(): BelongsTo { return $this->belongsTo(Room::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    /**
     * Проверка, свободен ли номер на указанные даты.
     * Возвращает true, если есть пересечение (номер занят).
     */
    public static function isRoomOccupied($roomId, $checkIn, $checkOut): bool
    {
        return self::where('room_id', $roomId)
            ->where('status', '!=', 'cancelled') // Отмененные не считаем
            ->where(function ($query) use ($checkIn, $checkOut) {
                // Логика пересечения интервалов: (StartA <= EndB) and (EndA >= StartB)
                $query->where('check_in_date', '<=', $checkOut)
                      ->where('check_out_date', '>=', $checkIn);
            })->exists();
    }
}