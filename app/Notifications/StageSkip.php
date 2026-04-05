<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StageSkip extends Notification
{
    use Queueable;


    protected $leadName;
    protected $currentStatus;
    protected $newStatus;
    protected $reason;
    protected $requestedBy;

    public function __construct($leadName, $currentStatus, $newStatus, $reason, $requestedBy)
    {
        $this->leadName = $leadName;
        $this->currentStatus = $currentStatus;
        $this->newStatus = $newStatus;
        $this->reason = $reason;
        $this->requestedBy = $requestedBy;
    }


    public function via(object $notifiable): array
    {
        return ['database'];
    }



   
    public function toArray(object $notifiable): array
    {
        return [
            'lead_name' => $this->leadName,
            'current_status' => $this->currentStatus,
            'new_status' => $this->newStatus,
            'reason' => $this->reason,
            'requested_by' => $this->requestedBy,
            'message' => 'A stage skip request has been received.',
            'url' => url('/stage-permissions'),
        ];
    }


}
