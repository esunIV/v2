<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatusChangedNotification extends Notification
{
    public function __construct(public Ticket $ticket, public string $oldStatus)
    {}

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => "Статус заявки #{$this->ticket->number} изменен: " . 
                         __("status.{$this->oldStatus}") . " → " . 
                         __("status.{$this->ticket->status}"),
            'ticket_id' => $this->ticket->id
        ];
    }
}
