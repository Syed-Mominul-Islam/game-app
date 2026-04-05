<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuyTheme extends Model
{
    use HasFactory;
    
    protected $fillable = ['theme_id','user_id','status'];
}
