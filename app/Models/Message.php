<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id','sender_id','type','message','reply_to_id','read_at'
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function attachments()
    {
        return $this->hasMany(MessageAttachment::class);
    }

    public function replyTo()
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }
}
