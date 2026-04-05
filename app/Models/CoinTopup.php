<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoinTopup extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'coins',
        'amount_minor',
        'currency',
        'status',
        'stripe_session_id',
        'stripe_payment_intent_id',
    ];

    // Optional
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
