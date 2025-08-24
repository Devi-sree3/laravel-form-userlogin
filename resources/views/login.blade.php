<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Login</h2>
<form method="POST" action="/login">
    @csrf
    <input type="text" name="name" placeholder="name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <!-- <input type="text" name="phone" placeholder="Phone" required><br> -->
    <button type="submit">Login</button>
</form>
</body>
</html>
