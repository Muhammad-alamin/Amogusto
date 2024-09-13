<!DOCTYPE html>
<html>
<head>
    <title>User Registration Confirmation</title>
</head>
<body>
    <h1>New User Registered</h1>
    <p>Username: {{ $user->name }}</p>
    <p>Email: {{ $user->email }}</p>
    <p>Mobile: {{ $user->mobile }}</p>
</body>
</html>
