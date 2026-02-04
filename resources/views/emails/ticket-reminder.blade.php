<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ticket Reminder Notification</title>
</head>
<body>
    <h2>Ticket Reminder Notification</h2>

    <p>
        This is a reminder regarding the following ticket that requires your attention:
    </p>

    <table cellpadding="5" cellspacing="0" border="0">
        <tr>
            <td><strong>Ticket Number</strong></td>
            <td>: {{ $ticket->ticket_number }}</td>
        </tr>
        <tr>
            <td><strong>Department</strong></td>
            <td>: {{ $ticket->department->name }}</td>
        </tr>
        <tr>
            <td><strong>Priority</strong></td>
            <td>: {{ $ticket->priority }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td>: {{ $ticket->status }}</td>
        </tr>
        <tr>
            <td><strong>Created At</strong></td>
            <td>: {{ $ticket->created_at->format('d M Y H:i') }}</td>
        </tr>
    </table>

    <br>

    <p>
        Please ensure that this ticket is reviewed and handled according to its priority level.
    </p>

    <br>

    <p>
        Thank you for your attention.
    </p>

    <br>

    <p>
        <em>This email was sent automatically by the system. Please do not reply to this message.</em>
    </p>
</body>
</html>
