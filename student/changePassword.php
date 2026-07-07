<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_SESSION['student_id'];

if (isset($_POST['change'])) {

    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $result = mysqli_query($conn, "SELECT password FROM students WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);

    if (!password_verify($current, $row['password'])) {

        echo "<script>alert('Current Password is Incorrect');</script>";

    } elseif ($new != $confirm) {

        echo "<script>alert('New Password and Confirm Password do not match');</script>";

    } else {

        $hashed = password_hash($new, PASSWORD_DEFAULT);

        mysqli_query($conn,
        "UPDATE students
         SET password='$hashed'
         WHERE id='$id'");

        echo "<script>
        alert('Password Changed Successfully');
        window.location='profile.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Change Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow-lg border-0">

<div class="card-header bg-success text-white">

<h3 class="text-center">
🔑 Change Password
</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">
Current Password
</label>

<input
type="password"
name="current_password"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
New Password
</label>

<input
type="password"
name="new_password"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Confirm Password
</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<div class="d-grid">

<button
type="submit"
name="change"
class="btn btn-success btn-lg">

Change Password

</button>

</div>

</form>

<hr>

<div class="text-center">

<a href="profile.php"
class="btn btn-secondary">

← Back to Profile

</a>

</div>

</div>

</div>

</div>

</div>

</div>
<script src="js/theme.js"></script>
</body>

</html>