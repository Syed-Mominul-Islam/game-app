<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuyRide extends Model
{
    use HasFactory;
    
    protected $fillable = ['ride_id','user_id','status'];
}
