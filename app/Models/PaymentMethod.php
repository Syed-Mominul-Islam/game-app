<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'image', 'details', 'is_active'];

    protected $casts = [
        'details' => 'array',
        'is_active' => 'boolean',
    ];
}
