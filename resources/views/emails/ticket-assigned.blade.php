<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Ticket Assigned</title>
</head>

<body>
    <h2>Hello {{ $user->name }},</h2>

    <p>A new ticket has been assigned to you.</p>

    <h3>Ticket Details</h3>

    <p><strong>Title:</strong> {{ $ticket->title }}</p>
    <p><strong>Priority:</strong> {{ $ticket->priority->value }}</p>
    <p><strong>Due Date:</strong> {{ $ticket->due_date?->format('Y-m-d') ?? 'Not specified' }}</p>

    <p>Thank you for using Ticket Tracker.</p>
</body>
</html>
