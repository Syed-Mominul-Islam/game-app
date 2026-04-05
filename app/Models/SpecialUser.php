<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialUser extends Model
{
    use HasFactory;


     protected $fillable = [
        'name', 'coin_threshold', 'vip_icon', 'vip_image', 'validity',
    ];

    public function frame()
    {
        return $this->hasOne(SpecialFrame::class, 'vip_id');
    }

    public function entranceEffect()
    {
        return $this->hasOne(EntranceEffect::class, 'vip_id');
    }

    public function car()
    {
        return $this->hasOne(Car::class, 'vip_id');
    }

    public function flyingMessage()
    {
        return $this->hasOne(FlyingMessage::class, 'vip_id');
    }

    public function gifts()
    {
        return $this->hasMany(SpecialGift::class, 'vip_id');
    }
}
