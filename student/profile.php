<?php
session_start();
include("../includes/db.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_SESSION['student_id'];

$sql = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>My Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold" href="../index.php">
🏠 Hostel CMS
</a>

<div>

<a href="../index.php" class="btn btn-light">
Home
</a>

<a href="../logout.php" class="btn btn-danger">
Logout
</a>
<button
id="themeToggle"
class="btn btn-outline-light ms-2">

🌙 Dark

</button>

</div>

</div>

</nav>

<!-- Profile -->

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow-lg border-0">

<div class="card-header bg-primary text-white text-center">

<h2>👤 Student Profile</h2>

</div>

<div class="card-body">

<div class="text-center mb-4">

<img
src="../profile/<?php echo htmlspecialchars($row['profile_image']); ?>"
class="rounded-circle shadow"
width="170"
height="170"
style="object-fit:cover;">

<h3 class="mt-3">
<?php echo htmlspecialchars($row['name']); ?>
</h3>

</div>

<table class="table table-bordered">

<tr>
<th>Roll Number</th>
<td><?php echo htmlspecialchars($row['roll_number']); ?></td>
</tr>

<tr>
<th>Course</th>
<td><?php echo htmlspecialchars($row['course']); ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo htmlspecialchars($row['email']); ?></td>
</tr>

<tr>
<th>Mobile</th>
<td><?php echo htmlspecialchars($row['mobile']); ?></td>
</tr>

<tr>
<th>Hostel</th>
<td><?php echo htmlspecialchars($row['hostel']); ?></td>
</tr>

<tr>
<th>Room Number</th>
<td><?php echo htmlspecialchars($row['room_number']); ?></td>
</tr>

<tr>
<th>Gender</th>
<td><?php echo htmlspecialchars($row['gender']); ?></td>
</tr>

<tr>
<th>Registered On</th>
<td><?php echo $row['created_at']; ?></td>
</tr>

</table>

<div class="text-center mt-4">

<a href="editProfile.php"
class="btn btn-warning me-2">

✏ Edit Profile

</a>

<a href="changePassword.php"
class="btn btn-success">

🔑 Change Password

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/theme.js"></script>
</body>

</html>