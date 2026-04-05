<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StageSkipFeedBack extends Notification
{
    use Queueable;

    protected string $message;
    protected int $leadId;
    protected string $status;


    public function __construct(string $message, int $leadId, string $status)
    {
        $this->message = $message;
        $this->leadId = $leadId;
        $this->status = $status;
    }


    public function via(object $notifiable): array
    {
        return ['database']; // You can remove 'mail' if only using database
    }


    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Stage Skip Request ' . ucfirst($this->status))
            ->line($this->message)
            ->action('View Lead', route('leads.show', $this->leadId))
            ->line('Thank you for using our CRM!');
    }


    public function toArray(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'lead_id' => $this->leadId,
            'status' => $this->status,
            'url' => route('leads.show', $this->leadId),
        ];
    }
}
