<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Registered_Students.xls");

echo "<table border='1'>";

echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Roll Number</th>
<th>Course</th>
<th>Email</th>
<th>Mobile</th>
<th>Hostel</th>
<th>Room Number</th>
<th>Gender</th>
<th>Registered On</th>
</tr>";

$sql = "SELECT * FROM students ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result))
{
    echo "<tr>";

    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['roll_number']."</td>";
    echo "<td>".$row['course']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['mobile']."</td>";
    echo "<td>".$row['hostel']."</td>";
    echo "<td>".$row['room_number']."</td>";
    echo "<td>".$row['gender']."</td>";
    echo "<td>".$row['created_at']."</td>";

    echo "</tr>";
}

echo "</table>";
?>