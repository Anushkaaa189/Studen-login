<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="logo">
    <img src="images/logo.png">
    <span>Doon University</span>
</div>

<div class="login-container">
    <h2>Login</h2>

    <form action="authenticate.php" method="POST">

        <input type="text" name="user_id" placeholder="Student ID / Admin Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="switch">
            <input type="radio" name="role" value="student" id="student" checked>
            <input type="radio" name="role" value="admin" id="admin">

            <label for="student">Student</label>
            <label for="admin">Admin</label>

            <div class="slider"></div>
        </div>

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>