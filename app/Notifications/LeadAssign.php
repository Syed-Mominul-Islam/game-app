<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Lead;

class LeadAssign extends Notification implements ShouldQueue
{
    use Queueable;

    protected $lead;
    protected $assigner;


    public function __construct(Lead $lead, ?string $assignerName = null)
    {
        $this->lead = $lead;
        $this->assigner = $assignerName;
    }


    public function via($notifiable)
    {
        return ['database'];  
    }


    public function toArray($notifiable)
    {
        return [
            'lead_id' => $this->lead->id,
            'lead_type' => $this->lead->type,
            'lead_status_id' => $this->lead->status_id,
            'assigner' => $this->assigner,
            'message' => "You have been assigned a new lead",
            'url' => route('leads.show', $this->lead->id),
        ];
    }
}
