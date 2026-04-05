<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;
    
    
    protected $fillable = [
        'user_id',
        'payment_method_id',
        'amount',
        'fields',
        'status',
    ];

    protected $casts = [
        'fields' => 'array',
    ];
    
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }
    
    
}
