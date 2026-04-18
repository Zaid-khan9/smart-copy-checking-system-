<?php
include "config.php";

if(isset($_POST['upload'])){
    $rollno = $_POST['rollno'];
    $subject = $_POST['subject'];
    $branch =$_POST['branch'];
    $pdf = $_FILES['pdf']['name'];
    move_uploaded_file($_FILES['pdf']['tmp_name'], "uploads/".$pdf);

    mysqli_query($conn,"INSERT INTO copies 
    (rollno,subject,branch,pdf_file,status)
    VALUES('$rollno','$subject','$branch','$pdf','Pending')");

    echo "Copy Uploaded Successfully";
    
}

?>
<form method="post" enctype="multipart/form-data">
    <h4>Answer Sheet Number: <input type="text" name="rollno"></h4>
    <h4>Subject: <input type="text" name="subject"></h4>
    <h4>Branch: <input type="text" name="branch"></h4>
    <h4>Upload PDF: <input type="file" name="pdf"></h4>
    <button name="upload">Upload</button>
</form>
<style>
/* Background */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #ee8d74, #ACB6E5);
}

/* Main Box */
form {
    background: rgba(255, 255, 255, 0.15);
    padding: 40px;
    border-radius: 20px;
    backdrop-filter: blur(15px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    width: 350px;
    text-align: center;
    color: #f1f9f6;
}

/* Heading */
h4 {
    text-align: center;
    margin-bottom: 25px;
    color:black;
    font-weight: bold;
    letter-spacing: 1px;
}

/* Inputs */
input[type="text"],
input[type="file"] {
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    border: none;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
}

/* File input custom style */
input[type="file"] {
    background: white;
    cursor: pointer;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    border-radius: 12px;
    background: #00c6ff;
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s ease;
}

/* Button Hover */
button:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(0, 114, 255, 0.8);
}

/* Input Focus Effect */
input:focus {
    box-shadow: 0 0 8px #00c6ff;
}
</style>


