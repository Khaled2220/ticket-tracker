<?php

namespace App\Listeners;

use App\Events\OverdueTicketEvent;
use App\Jobs\SendOverdueTicketNotification;

class HandleOverdueTicket
{
    /**
     * Handle the event.
     */
    public function handle(OverdueTicketEvent $event): void
    {
        SendOverdueTicketNotification::dispatch($event->ticket);
    }
}
