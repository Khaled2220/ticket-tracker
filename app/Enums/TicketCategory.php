<?php

namespace App\Enums;

enum TicketCategory: string
{
    case BUG = 'bug';
    case FEATURE = 'feature';
    case SUPPORT = 'support';
}
