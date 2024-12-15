<!DOCTYPE html>
<html>
<head>
    <title>Recover Password</title>
</head>
<body>
    <h1>Hello</h1>
    <p>You requested a password reset. Click the link below to reset your password:</p>
    <a href="{{ url('/reset-password?email=' . $mailData['email'] . '&token=' . $mailData['token']) }}">Reset Password</a>
    <p>If you did not request a password reset, please ignore this email.</p>
</body>
</html>
