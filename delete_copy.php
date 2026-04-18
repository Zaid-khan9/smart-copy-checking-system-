<?php
include 'config.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // PDF file ka naam nikal lo
    $get = mysqli_query($conn, "SELECT pdf_file FROM copies WHERE id='$id'");
    $row = mysqli_fetch_assoc($get);

    // File delete karo (agar exist karti ho)
    if (file_exists("uploads/" . $row['pdf_file'])) {
        unlink("uploads/" . $row['pdf_file']);
    }

    // Database se delete
    mysqli_query($conn, "DELETE FROM copies WHERE id='$id'");

    header("Location: teacher_dashboard.php");
    exit;
}
?>
