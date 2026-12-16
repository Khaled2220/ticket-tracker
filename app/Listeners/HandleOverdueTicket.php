<?php

namespace App\Listeners;

use App\Events\OverdueTicketEvent;
use App\Jobs\SendOverdueTicketNotification;


class HandleOverdueTicket
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OverdueTicketEvent $event): void
    {
        SendOverdueTicketNotification::dispatch($event->ticket);
    }
}
