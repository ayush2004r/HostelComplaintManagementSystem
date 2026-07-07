<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "SELECT * FROM complaints
        WHERE student_id='$student_id'
        ORDER BY id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>My Complaints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a href="../index.php"
class="navbar-brand fw-bold">

🏠 Hostel CMS

</a>

<div>

<a href="newComplaint.php"
class="btn btn-warning">

New Complaint

</a>

<a href="../logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>

📋 My Complaints

</h3>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Category</th>

<th>Priority</th>

<th>Title</th>

<th>Status</th>

<th>Date</th>

<th>Image</th>
<th>Action</th>

</tr>

</thead>

<tbody>
<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>

<?php

if($row['priority']=="High")
{

echo "<span class='badge bg-danger'>High</span>";

}
elseif($row['priority']=="Medium")
{

echo "<span class='badge bg-warning text-dark'>Medium</span>";

}
else
{

echo "<span class='badge bg-success'>Low</span>";

}

?>

</td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td>

<?php

if($row['status']=="Pending")
{

echo "<span class='badge bg-warning text-dark'>Pending</span>";

}
elseif($row['status']=="In Progress")
{

echo "<span class='badge bg-info'>In Progress</span>";

}
else
{

echo "<span class='badge bg-success'>Resolved</span>";

}

?>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<?php

if($row['image']!="")
{

?>

<img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>"
width="80"
class="rounded">

<?php
}
else
{

echo "No Image";

}

?>

</td>
<td>

<?php

if($row['status']=="Resolved"){

?>

<a href="feedback.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

⭐ Give Feedback

</a>

<?php

}else{

echo "<span class='text-muted'>Not Available</span>";

}

?>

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
<script src="js/theme.js"></script>
</body>

</html>    