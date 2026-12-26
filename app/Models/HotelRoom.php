<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class HotelRoom extends Model
{
    protected $fillable = [
        'room_number',
        'floor',
        'is_active',
    ];

    protected $hidden = [
        'guest_access_token',
    ];

    protected static function booted(): void
    {
        static::creating(function ($room) {
            if (empty($room->guest_access_token)) {
                $room->guest_access_token = Str::random(64);
            }
        });
    }
}
