<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class LeadIncompleteNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $lead;
    protected $notifiedAs;

    public function __construct(Lead $lead, $notifiedAs)
    {
        $this->lead = $lead;
        $this->notifiedAs = $notifiedAs; // 'user' or 'admin'
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'lead_id'      => $this->lead->id,
            'type'         => $this->lead->type,
            'name'         => $this->lead->name,
            'phone_number' => $this->lead->phone_number,
            'notified_as'  => $this->notifiedAs,
            'message'      => $this->notifiedAs === 'admin'
                                ? 'Lead is still incomplete after 5 days.'
                                : 'Lead is incomplete and needs attention.',
            'url'          => route('leads.show', $this->lead->id)
        ];
    }
}
