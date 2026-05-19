<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>New Organizer Request</h2>

<p><strong>Full Name:</strong> {{ $data['full_name'] }}</p>

<p><strong>Phone:</strong> {{ $data['phone'] }}</p>

<p><strong>Organization:</strong> {{ $data['organization_name'] }}</p>

<p><strong>Event Details:</strong></p>

<p>{{ $data['event_details'] }}</p>

</body>
</html>
