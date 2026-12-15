<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketCommentNotification extends Notification
{
    use Queueable;

    public function __construct(public Comment $comment)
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
            ->subject('New Ticket Comment')
            ->greeting('Hello ' . $notifiable->name)
            ->line('A new comment was added to a ticket you are involved in.')
            ->line('Ticket: ' . $this->comment->ticket->title)
            ->line('Comment: ' . $this->comment->body)
            ->action('View Tickets', url('/tickets'))
            ->line('Thank you for using Ticket Tracker.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New Ticket Comment',
            'message' => 'A new comment was added to a ticket.',
            'ticket_id' => $this->comment->ticket_id,
            'ticket_title' => $this->comment->ticket->title,
            'comment_id' => $this->comment->id,
        ];
    }
}
