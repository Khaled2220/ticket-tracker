<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(public Ticket $ticket)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Ticket Assigned')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A new ticket has been assigned to you.')
            ->line('Ticket: ' . $this->ticket->title)
            ->line('Priority: ' . $this->ticket->priority->value)
            ->line('Due Date: ' . ($this->ticket->due_date?->format('Y-m-d') ?? 'Not specified'))
            ->action('View Tickets', url('/tickets'))
            ->line('Thank you for using Ticket Tracker.');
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
