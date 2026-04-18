<?php
include "config.php";
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM copies WHERE id=$id"));
?>

<h2>Check Copy</h2>

<iframe src="uploads/<?php echo $data['pdf_file']; ?>" 
        width="100%" height="500px"></iframe>

<form method="post" action="save_marks.php">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    Marks: <input type="number" name="marks"><br><br>
    Remarks:<br>
    <textarea name="remarks"></textarea><br><br>
    <button>Submit</button>
</form>
