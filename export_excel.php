<?php
include "config.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=copy_result.xls");

echo "<table border='1'>";
echo "<tr>
        <th>Answer Sheet Number</th>
        <th>Subject</th>
        <th>Branch</th>
        <th>Marks</th>
        <th>Status</th>
      </tr>";

$result = mysqli_query($conn, "SELECT rollno, subject, branch, marks, status FROM copies");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>".$row['rollno']."</td>
            <td>".$row['subject']."</td>
            <td>".$row['branch']."</td>
            <td>".$row['marks']."</td>
            <td>".$row['status']."</td>
          </tr>";
}

echo "</table>";
?>
