<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2>Reset Password</h2>

    <form action="reset_password.php" method="POST">

       
        <div class="input-group">
             <label>Username</label>
              <input type="text" name="username" placeholder="Enter New username" required>
            <label>New Password</label>
            <input type="password" name="new_password" placeholder="Enter New Password" required>
        </div>

        <button type="submit" class="login-button">Reset Password</button>

    </form>

</div>

</body>
</html>