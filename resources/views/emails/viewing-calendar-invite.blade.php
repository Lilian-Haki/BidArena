<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Property viewing invitation</title>
</head>
<body>
    <h1>Viewing invitation</h1>
    <p>Your viewing for <strong>{{ $listing->name ?: 'the BidHub listing' }}</strong> is scheduled for {{ $parsedViewingDate->format('l, F j, Y') }}.</p>
    <p>Location: {{ $listing->location ?: 'Nairobi, Kenya' }}</p>
    <p>Open the attached calendar invitation to add this event to your calendar.</p>
</body>
</html>
