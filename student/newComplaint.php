<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register Complaint</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="../css/style.css">

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold" href="../index.php">
🏠 Hostel CMS
</a>

<div>

<a href="../index.php" class="btn btn-light me-2">
Home
</a>

<a href="myComplaints.php" class="btn btn-success me-2">
My Complaints
</a>

<a href="../logout.php" class="btn btn-danger">
Logout
</a>

</div>

</div>

</nav>

<!-- Complaint Form -->
<div class="container-fluid py-4 px-4">

<div class="row">

<div class="col-12">

<div class="card shadow-lg border-0 rounded-4 w-100">
<div class="card-header bg-primary text-white text-center">

<h2>
📝 Register Complaint
</h2>

<p class="mb-0">
Welcome,
<strong><?php echo htmlspecialchars($_SESSION['student_name']); ?></strong>
</p>

</div>

<div class="card-body p-4">

<form action="save_complaint.php" method="POST" enctype="multipart/form-data">

<div class="row">

<!-- Category -->

<div class="col-md-6 mb-3">

<label class="form-label">
Complaint Category
</label>

<select class="form-select" name="category" required>

<option value="">Select Category</option>

<option>Electrical</option>
<option>Plumbing</option>
<option>Wi-Fi</option>
<option>Cleaning</option>
<option>Furniture</option>
<option>Water Supply</option>
<option>Security</option>
<option>Others</option>

</select>

</div>

<!-- Priority -->

<div class="col-md-6 mb-3">

<label class="form-label">
Priority
</label>

<select class="form-select" name="priority">

<option>Low</option>
<option selected>Medium</option>
<option>High</option>

</select>

</div>

<!-- Title -->

<div class="col-12 mb-3">

<label class="form-label">
Complaint Title
</label>

<input
type="text"
class="form-control"
name="title"
placeholder="Enter Complaint Title"
required>

</div>

<!-- Description -->

<div class="col-12 mb-3">

<label class="form-label">
Complaint Description
</label>

<textarea
class="form-control"
rows="5"
name="description"
placeholder="Describe your complaint..."
required></textarea>

</div>

<!-- Room -->

<div class="col-md-6 mb-3">

<label class="form-label">
Room Number
</label>

<input
type="text"
class="form-control"
name="room"
placeholder="Room Number"
required>

</div>

<!-- Image -->

<div class="col-md-6 mb-3">

<label class="form-label">
Upload Image
</label>

<input
type="file"
class="form-control"
name="image"
accept="image/*">

</div>

<!-- Submit -->

<div class="col-12 text-center mt-3">

<button
type="submit"
class="btn btn-primary btn-lg px-5">

<i class="bi bi-send-fill"></i>

Submit Complaint

</button>

</div>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<!-- Footer -->

<footer class="bg-dark text-white text-center mt-5 p-3">

<p class="mb-0">
© 2026 Hostel Complaint Management System
</p>

<p class="mb-0">
Developed by <strong>Ayush Raj</strong>
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/theme.js"></script>
</body>
</html>