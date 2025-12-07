<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <form method="post" action="process_login">
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" required>
        <br>

        <?php if (isset($show_password_field) && $show_password_field) : ?>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
            <br>
        <?php endif; ?>

        <input type="submit" value="Login">
    </form>
</body>
</html>
