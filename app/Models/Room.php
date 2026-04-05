<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'host_id',
        'room_name',
        'visibility',
        'password',
        'room_topic',
        'type',      // audio | video
        'status',    // live | closed | banned
    ];


    public function host() {
        return $this->belongsTo(User::class, 'host_id');
    }
    public function members() {
        return $this->hasMany(RoomMember::class);
    }
    
    protected $casts = [
    'host_id' => 'integer',
];

    protected $hidden = [
        'password',
    ];

}
