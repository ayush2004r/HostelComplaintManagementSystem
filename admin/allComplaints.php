<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$search = "";
$status = "";

$sql = "SELECT complaints.*, students.name
        FROM complaints
        INNER JOIN students
        ON complaints.student_id = students.id
        WHERE 1";

if(isset($_GET['search']) && $_GET['search']!=""){

    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $sql .= " AND (
                students.name LIKE '%$search%'
                OR complaints.title LIKE '%$search%'
              )";
}

if(isset($_GET['status']) && $_GET['status']!=""){

    $status = mysqli_real_escape_string($conn,$_GET['status']);

    $sql .= " AND complaints.status='$status'";
}

$sql .= " ORDER BY complaints.id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>All Complaints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="dashboard.php">

👨‍💼 Admin Dashboard

</a>

<div>

<a href="dashboard.php" class="btn btn-primary">

Dashboard

</a>

<a href="logout.php" class="btn btn-danger">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>📋 All Complaints</h3>

</div>

<div class="card-body">
<form method="GET" class="mb-4">

<div class="row">

<div class="col-md-5">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by Student or Complaint Title"
value="<?php echo htmlspecialchars($search); ?>">

</div>

<div class="col-md-4">

<select
name="status"
class="form-select">

<option value="">All Status</option>

<option value="Pending"
<?php if($status=="Pending") echo "selected"; ?>>

Pending

</option>

<option value="In Progress"
<?php if($status=="In Progress") echo "selected"; ?>>

In Progress

</option>

<option value="Resolved"
<?php if($status=="Resolved") echo "selected"; ?>>

Resolved

</option>

</select>

</div>

<div class="col-md-3">

<button
class="btn btn-primary">

🔍 Search

</button>

<a href="allComplaints.php"
class="btn btn-secondary">

Reset

</a>

</div>

</div>

</form>    

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Student</th>

<th>Category</th>

<th>Priority</th>

<th>Title</th>

<th>Room</th>

<th>Status</th>

<th>Image</th>

<th>Action</th>

</tr>

</thead>

<tbody>
<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo htmlspecialchars($row['category']); ?></td>

<td><?php echo htmlspecialchars($row['priority']); ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['room_number']); ?></td>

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

<td>

<?php

if($row['image']!="")
{

?>

<img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>"
width="70"
class="rounded">

<?php

}else{

echo "No Image";

}

?>

</td>

<td>

<a href="updateStatus.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">

Update

</a>

<a href="deleteComplaint.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this complaint?')">

Delete

</a>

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