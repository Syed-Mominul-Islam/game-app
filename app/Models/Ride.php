<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    use HasFactory;


      protected $fillable = [
        'ride_name',
        'coins',
        'validity_type',
        'validity',
        'image',
    ];
}
