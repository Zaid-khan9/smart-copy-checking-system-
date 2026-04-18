<?php
include "config.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
    $data = mysqli_fetch_assoc($q);

    if($data){
        if($data['role']=="admin")
            header("Location: admin_upload.php");
        else
            header("Location: teacher_dashboard.php");
    } else {
        echo "Invalid Login";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login Form</title>
<style>
body{
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;

    /* Background Image */
    background: url('niet.png') no-repeat center center/cover;
}

/* Blur Effect */
body::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: inherit;
    filter: blur(3px);
    z-index: -1;
}

/* Login Box */
.login-box {
    background: rgba(255, 255, 255, 0.2);
    padding: 30px;
    border-radius: 15px;
    backdrop-filter: blur(5px);
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    text-align: center;
    width: 300px;
    color:solid black;
}

.login-box h2 {
    color: white;
}

.login-box input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: none;
    border-radius: 5px;
}

.login-box button {
    width: 100%;
    padding: 10px;
    background: lightblue;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}
</style>
</head>
<body>
<form method="post" action="admin_upload.php">
<div class="login-box">
    <h2>Admin Panel</h2>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</div>
</form>
</body>
</html>
