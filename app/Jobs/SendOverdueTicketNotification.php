<?php

namespace App\Jobs;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Models\Ticket;
use App\Notifications\OverdueTicketNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendOverdueTicketNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Ticket $ticket)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $ticket = $this->ticket;

        if ( 
            ! $ticket->due_date || ! $ticket->due_date->isBefore(today()) || in_array($ticket->status, [TicketStatus::RESOLVED,TicketStatus::CLOSED,])
        )
        
        {
            return ;
        }

        $ticket->loadMissing(['assignee', 'project.users']);

        $recipients = collect();

        if ($ticket->assignee) {
            $recipients->push($ticket->assignee);
        }

        $recipients = $recipients->merge(
            $ticket->project->users->filter(
                fn (User $user) => $user->role === UserRole::MANAGER
            )
        );

        $recipients = $recipients->merge(
            User::query()
                ->where('role', UserRole::ADMIN)
                ->get()
        );

        $recipients->unique('id')->each(function (User $user) use ($ticket) {
            $alreadyNotified = $user->notifications()
                ->where('type', OverdueTicketNotification::class)
                ->where('data->ticket_id', $ticket->id)
                ->whereDate('created_at', today())
                ->exists();

            if (! $alreadyNotified) {
                $user->notify(new OverdueTicketNotification($ticket));
            }
        });
    }
}
