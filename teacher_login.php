<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM teachers 
         WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['teacher'] = $username;
        header("Location: teacher_dashboard.php");
        exit;
    } else {
        $error = "Invalid Username or Password";
    }
}
?>



<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Login</title>
    <link rel="stylesheet" href="style.css"> <!-- Apni CSS file ka naam yaha daalo -->
</head>
<body>

<div class="login-container">
    <h2>Teacher Login</h2>

    <form action="teacher_dashboard.php" method="POST">
        
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter Username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>

        <button type="submit" class="login-button">Login</button>
        <a href="forget_password.php" class="forget-password">Forget Password?</a>

    </form>

</div>

</body>
</html>







<style>
body {
    font-family: 'Arial', sans-serif;
    background-color: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.login-container {
    background-color: #ffffff;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    width: 350px;
    text-align: center;
}

.login-container h2 {
    color: #333;
    margin-bottom: 1.5rem;
}

.input-group {
    margin-bottom: 1rem;
    text-align: left;
}

.input-group label {
    display: block;
    margin-bottom: 0.5rem;
    color: #666;
}

.input-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-sizing: border-box; /* Ensures padding doesn't affect width */
}

.login-button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 5px;
    background-color: #0056b3;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.login-button:hover {
    background-color: #004494;
}

.forgot-password {
    margin-top: 1rem;
    font-size: 14px;
    color: #0056b3;
    text-decoration: none;
}
</style>