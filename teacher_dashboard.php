<?php

include "config.php";
$result = mysqli_query($conn,"SELECT * FROM copies");
?>
<form method="post" action="export_excel.php">
    <button type="submit" name="export">
        Export Result to Excel
    </button>
</form>
<br>

<h2>Teacher Dashboard</h2>


<table border="1">
<tr>
    <th>Answer Sheet Number</th>
    <th>Subject</th>
    <th>Branch</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['rollno']; ?></td>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['branch']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="view_copy.php?id=<?php echo $row['id']; ?>">Check</a> |
        <a href="teacher_dashboard.php?delete_id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete this copy?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</table>

<?php
include "config.php";

/* DELETE COPY */
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM copies WHERE id='$id'");
    header("Location: teacher_dashboard.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM copies");
?>

