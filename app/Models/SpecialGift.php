<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialGift extends Model
{
    use HasFactory;

     protected $fillable = [
        'vip_id',
        'image',
        'status',
    ];

    public function vip()
    {
        return $this->belongsTo(SpecialUser::class, 'vip_id');
    }
}
