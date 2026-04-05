<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoinTransaction extends Model
{
    use HasFactory;
    
    
    protected $fillable = [
        'added_id',
        'recept_id',
        'send_id',
        'coin',
        'type',
        'account_type',
    ];

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_id');
    }

    public function receptUser()
    {
        return $this->belongsTo(User::class, 'recept_id');
    }

    public function sendUser()
    {
        return $this->belongsTo(User::class, 'send_id');
    }
    
    
    
}
