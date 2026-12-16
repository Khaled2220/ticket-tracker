<?php

namespace App\Console\Commands;

use App\Enums\TicketStatus;
use App\Events\OverdueTicketEvent;
use App\Models\Ticket;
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
            ->whereNotIn('status', [TicketStatus::RESOLVED,TicketStatus::CLOSED,])
            ->chunkById(100, function ($tickets) {
                foreach ($tickets as $ticket) {
                    OverdueTicketEvent::dispatch($ticket);
                }
            });

        $this->info('Overdue ticket events dispatched successfully.');

        return self::SUCCESS;
    }
}
