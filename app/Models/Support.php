<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    use HasFactory;


    protected $fillable = [
        'heading',
        'subheading',
        'phone_number',
        'phone_number2',
        'whatsapp_number',
        'whatsapp_number2',
        'email',
    ];

}
