<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StagePermission extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'current_status_id',
        'new_status_id',
        'reason',
        'status',
        'added_id',
    ];




     // Relationship to Lead
    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    // Relationship to current status
    public function currentStatus()
    {
        return $this->belongsTo(Status::class, 'current_status_id');
    }

    // Relationship to new status
    public function newStatus()
    {
        return $this->belongsTo(Status::class, 'new_status_id');
    }

    // Relationship to the user who added this permission (added_id)
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_id');
    }


    
}
