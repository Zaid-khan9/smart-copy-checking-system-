<?php
include "config.php";

$id = $_POST['id'];
$marks = $_POST['marks'];
$remarks = $_POST['remarks'];

mysqli_query($conn,"UPDATE copies SET 
marks='$marks',
remarks='$remarks',
status='Checked'
WHERE id=$id");

header("Location: teacher_dashboard.php");
?>
