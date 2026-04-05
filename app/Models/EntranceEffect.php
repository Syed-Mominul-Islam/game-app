<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntranceEffect extends Model
{
    use HasFactory;


    protected $fillable = [
        'vip_id',
        'image',
    ];

    public function vip()
    {
        return $this->belongsTo(SpecialUser::class, 'vip_id');
    }
}
