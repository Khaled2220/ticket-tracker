<?php

namespace App\Console\Commands;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\OverdueTicketNotification;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:send-overdue-ticket-notifications')]
#[Description('Send notifications for overdue tickets')]
class SendOverdueTicketNotifications extends Command
{
    /**
     * Execute the console command.
     */
   public function handle(): int
    {
        Ticket::query()
            ->whereDate('due_date', '<', today())
            ->whereNotIn('status', [
                TicketStatus::RESOLVED,
                TicketStatus::CLOSED,
            ])
            ->with(['assignee', 'project.users'])
            ->chunkById(100, function ($tickets) {
                foreach ($tickets as $ticket) {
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

                    $recipients
                        ->unique('id')
                        ->each(function (User $user) use ($ticket) {
                            $alreadyNotified = $user->notifications()
                                ->where('type', OverdueTicketNotification::class)
                                ->where('data->ticket_id', $ticket->id)
                                ->whereDate('created_at', today())
                                ->exists();

                            if (! $alreadyNotified) {
                                $user->notify(
                                    new OverdueTicketNotification($ticket)
                                );
                            }
                        });
                }
            });

        $this->info('Overdue ticket notifications sent successfully.');

        return self::SUCCESS;
    }
}
