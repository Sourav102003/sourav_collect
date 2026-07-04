<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Hello {{ $user->name }}</h2>

    <p>Your email is: {{ $user->email }}</p>

    <p>This is a test email sent from Laravel using Mailtrap.</p>

    <p>Thank you!</p>
</body>
</html>