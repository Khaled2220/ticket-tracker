<?php

namespace App\Notifications;

use App\Mail\TicketAssignedMail;
use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Ticket $ticket)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toMail(object $notifiable): TicketAssignedMail
    {
        return new TicketAssignedMail($this->ticket, $notifiable);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New Ticket Assigned',
            'message' => 'A new ticket has been assigned to you.',
            'ticket_id' => $this->ticket->id,
            'ticket_title' => $this->ticket->title,
        ];
    }
}
