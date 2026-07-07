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

$sql = "SELECT * FROM students WHERE 1";

if(isset($_GET['search']) && $_GET['search'] != ""){

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $sql .= " AND (
        name LIKE '%$search%'
        OR roll_number LIKE '%$search%'
        OR hostel LIKE '%$search%'
    )";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

$totalStudents = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Registered Students</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<style>

body{
    background:#f5f7fb;
}

.card{
    border:none;
    border-radius:15px;
}

.table img{
    object-fit:cover;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="dashboard.php">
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

<!-- Header -->

<div class="card shadow-lg mb-4">

<div class="card-body d-flex justify-content-between align-items-center">

<div>

<h2 class="text-primary fw-bold">
👨 Registered Students
</h2>

<p class="text-muted mb-0">
Manage all registered hostel students
</p>

</div>

<div>

<span class="badge bg-primary fs-5 p-3">

Total Students :
<?php echo $totalStudents; ?>

</span>

</div>

</div>

</div>

<!-- Search -->

<div class="card shadow mb-4">

<div class="card-body">

<form method="GET">

<div class="row g-3">

<div class="col-md-8">

<input
type="text"
name="search"
class="form-control form-control-lg"
placeholder="🔍 Search by Name, Roll Number or Hostel"
value="<?php echo htmlspecialchars($search); ?>">

</div>

<div class="col-md-2">

<button
type="submit"
class="btn btn-primary btn-lg w-100">

<i class="bi bi-search"></i>

Search

</button>

</div>

<div class="col-md-2">

<a
href="students.php"
class="btn btn-secondary btn-lg w-100">

Reset

</a>

</div>

</div>

</form>

</div>

</div>

<!-- Students Table -->

<div class="card shadow-lg">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">
📋 Registered Students List
</h4>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover table-bordered align-middle">

<thead class="table-dark">

<tr>

<th>Photo</th>

<th>Name</th>

<th>Roll No.</th>

<th>Course</th>

<th>Email</th>

<th>Mobile</th>

<th>Hostel</th>

<th>Room</th>

<th>Gender</th>

<th>Registered On</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

$image = !empty($row['profile_image']) ? $row['profile_image'] : "default.png";

?>

<tr>

<td>

<img
src="../profile/<?php echo htmlspecialchars($image); ?>"
width="60"
height="60"
class="rounded-circle border border-2 border-primary shadow"
style="object-fit:cover;">

</td>

<td>

<strong>

<?php echo htmlspecialchars($row['name']); ?>

</strong>

</td>

<td><?php echo htmlspecialchars($row['roll_number']); ?></td>

<td><?php echo htmlspecialchars($row['course']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['mobile']); ?></td>

<td><?php echo htmlspecialchars($row['hostel']); ?></td>

<td><?php echo htmlspecialchars($row['room_number']); ?></td>

<td><?php echo htmlspecialchars($row['gender']); ?></td>

<td>

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="10" class="text-center text-danger fw-bold">

No Registered Students Found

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/theme.js"></script>
</body>

</html>