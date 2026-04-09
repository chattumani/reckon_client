<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Password Reset</title>
</head>
<body>

<p>Hello Admin,</p>

<p>You have requested to reset your admin account password.</p>

<p>
    Click the link below to reset your password:
</p>

<p>
    <a href="{{ $link }}" target="_blank">
        Reset Password
    </a>
</p>

<p>
    If you did not request this, please ignore this email.
</p>

<p>
    Thanks,<br>
    {{ config('app.name') }}
</p>

</body>
</html>
