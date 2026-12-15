<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketCommentNotification;
use Illuminate\Database\Eloquent\Collection;

class CommentService
{
    public function create(Ticket $ticket, User $user, array $data): Comment
    {
        $comment = $ticket->comments()->create([
            'user_id' => $user->id,
            'body' => $data['body'],
        ]);

        $recipients = collect([ $ticket->creator, $ticket->assignee,])
            ->filter()
            ->unique('id')
            ->reject(fn (User $recipient) => $recipient->id === $user->id);

        foreach ($recipients as $recipient) {
            $recipient->notify(
                new TicketCommentNotification($comment)
            );
        }

        return $comment;
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }

    public function getByTicket(Ticket $ticket): Collection
    {
        return $ticket->comments()
            ->with('user')
            ->latest()
            ->get();
    }

}
