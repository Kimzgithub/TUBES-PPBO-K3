<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $notificationMessage->getTitle() }}</title>
</head>
<body>
    <h2>Halo, {{ $recipient->name }}!</h2>
    <p>{{ $notificationMessage->getBody() }}</p>
    <p>Kamu menerima notifikasi baru dari {{ $notificationMessage->getActor()->name }}.</p>
</body>
</html>
