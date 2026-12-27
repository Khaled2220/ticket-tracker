<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Ticket Comment</title>
</head>

<body>
    <h2>Hello {{ $user->name }},</h2>

    <p>A new comment was added to a ticket you are involved in.</p>

    <h3>Ticket Details</h3>

    <p><strong>Title:</strong> {{ $ticket->title }}</p>

    <h3>Comment</h3>

    <p>{{ $comment->body }}</p>

    <p>Thank you for using Ticket Tracker.</p>
</body>
</html>
