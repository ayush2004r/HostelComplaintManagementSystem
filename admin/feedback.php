<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$sql = "
SELECT
feedback.*,
students.name,
complaints.title

FROM feedback

INNER JOIN students
ON feedback.student_id = students.id

INNER JOIN complaints
ON feedback.complaint_id = complaints.id

ORDER BY feedback.id DESC
";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Student Feedback</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a href="dashboard.php"
class="navbar-brand">

👨‍💼 Admin Dashboard

</a>

<div>

<a href="dashboard.php"
class="btn btn-primary">

Dashboard

</a>

<a href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>

⭐ Student Feedback

</h3>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Student</th>

<th>Complaint</th>

<th>Rating</th>

<th>Comment</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php echo $row['id']; ?>

</td>

<td>

<?php echo htmlspecialchars($row['name']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['title']); ?>

</td>

<td>

<?php

for($i=1;$i<=$row['rating'];$i++){

echo "⭐";

}

?>

</td>

<td>

<?php echo htmlspecialchars($row['comment']); ?>

</td>

<td>

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6"
class="text-center text-danger">

No Feedback Available

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

</div>
<script src="js/theme.js"></script>
</body>

</html>