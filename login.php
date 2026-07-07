<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("includes/db.php");

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE email='$email'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['student_id'] = $row['id'];
            $_SESSION['student_name'] = $row['name'];
            $_SESSION['student_email'] = $row['email'];

            header("Location: index.php");
            exit();

        } else {

            echo "<script>alert('Incorrect Password');</script>";

        }

    } else {

        echo "<script>alert('Email not found');</script>";

    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | Hostel CMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/style.css">

</head>

<body class="login-page">

<div class="overlay">

<div class="login-box">

    <h2 class="mb-4 text-center fw-bold">
        Login to Hostel CMS
    </h2>

    <form method="POST">

        <div class="input-group mb-3">

            <span class="input-group-text">
                <i class="bi bi-person-fill"></i>
            </span>

            <input

         type="email"
      name="email"
      class="form-control"
       placeholder="Enter Email"
       required>

        </div>

        <div class="input-group mb-4">

            <span class="input-group-text">
                <i class="bi bi-lock-fill"></i>
            </span>

            <input
            type="password"
            name="password"
            class="form-control"
            placeholder="Enter Password"
            required>

        </div>

             <button
           type="submit"
           name="login"
           class="btn btn-primary btn-lg">
           Login
</button>
<div class="text-center mt-3">

<a href="forgotPassword.php">

Forgot Password?

</a>

</div>

    </form>

    <div class="text-center mt-4">

        Don't have an account?

        <a href="register.php">

            Register

        </a>

    </div>

</div>

</div>
<script src="js/theme.js"></script>
</body>

</html>