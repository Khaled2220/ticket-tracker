<?php

namespace App\Notifications;

use App\Mail\TicketCommentMail;
use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TicketCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Comment $comment)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toMail(object $notifiable): TicketCommentMail
    {
        return new TicketCommentMail($this->comment, $notifiable);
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
