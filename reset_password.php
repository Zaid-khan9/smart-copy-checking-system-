<?php
include "config.php";

if(isset($_POST['username']) && isset($_POST['new_password'])){

    $username = $_POST['username'];
    $new_password = $_POST['new_password'];

    // Password ko hash karo security ke liye
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    

    $update = mysqli_query($conn, 
        "UPDATE teachers SET password='$hashed_password' WHERE username='$username'"
    );

    if(mysqli_affected_rows($conn) > 0){
        echo "<script>
                alert('Password Updated Successfully!');
                window.location='teacher_login.php';
              </script>";
    } else {
        echo "<script>
                alert('Username not found!');
                window.location='forgot_password.php';
              </script>";
    }
}
?>
<?php
include "config.php";

if(isset($_POST['username']) && isset($_POST['new_username'])){

    $old_username = $_POST['username'];
    $new_username = $_POST['new_username'];

    $update = mysqli_query($conn,
        "UPDATE teachers SET username='$new_username' WHERE username='$old_username'"
    );

    if(mysqli_affected_rows($conn) > 0){
        echo "<script>
                alert('Username Updated Successfully!');
                window.location='teacher_login.php';
              </script>";
    } else {
        echo "<script>
                alert('Old Username not found!');
                window.location='teacher_login.php';
              </script>";
    }
}
?>