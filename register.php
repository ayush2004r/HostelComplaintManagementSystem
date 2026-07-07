<?php
include("includes/db.php");
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $roll = $_POST['roll'];
    $course = $_POST['course'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $hostel = $_POST['hostel'];
    $room = $_POST['room'];
    $gender = $_POST['gender'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password != $confirm){

        echo "<script>alert('Passwords do not match!');</script>";

    }else{

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO students
        (name, roll_number, course, email, mobile, hostel, room_number, gender, password)
        VALUES
        ('$name','$roll','$course','$email','$mobile','$hostel','$room','$gender','$password')";

        if(mysqli_query($conn,$sql)){

            echo "<script>
            alert('Registration Successful');
            window.location='login.php';
            </script>";

        }else{

            echo "<script>alert('".$conn->error."');</script>";

        }

    }

}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration | Hostel Complaint Management System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/register.css">

</head>

<body class="register-page">

<div class="overlay">

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow-lg border-0 rounded-4 p-4">

<div class="text-center mb-4">

<h2 class="text-primary fw-bold">
🏠 Hostel Complaint Management System
</h2>

<p class="text-muted">
Create Your Student Account
</p>

</div>

<form method="POST">

<div class="row">

<!-- Full Name -->

<div class="col-md-6 mb-3">

<label class="form-label">
Full Name
</label>

<input
type="text"
name="name"
class="form-control"
placeholder="Enter Full Name"
required>

</div>

<!-- Roll Number -->

<div class="col-md-6 mb-3">

<label class="form-label">
Roll Number
</label>

<input
type="text"
name="roll"
class="form-control"
placeholder="2305XXXX"
required>

</div>

<!-- Course -->

<div class="col-md-6 mb-3">

    <label class="form-label">
        Course
    </label>

    <select class="form-select" name="course" required>

        <option value="">Select Course</option>

        <option>B.Tech - Computer Science & Engineering (CSE)</option>
        <option>B.Tech - Computer Science & Communication Engineering (CSCE)</option>
        <option>B.Tech - Information Technology (IT)</option>
        <option>B.Tech - Electronics & Computer Engineering (ECE)</option>
        <option>B.Tech - Electrical Engineering (EE)</option>
        <option>B.Tech - Mechanical Engineering (ME)</option>
        <option>B.Tech - Civil Engineering (CE)</option>
        <option>B.Tech - Aerospace Engineering</option>

        <option>M.Tech</option>
        <option>MCA</option>
        <option>MBA</option>
        <option>BCA</option>
        <option>BBA</option>
        <option>B.Sc</option>
        <option>M.Sc</option>

    </select>

</div>

<!-- Email -->

<div class="col-md-6 mb-3">

<label class="form-label">
Email Address
</label>

<input
type="email"
name="email"
class="form-control"
placeholder="example@gmail.com"
required>

</div>

<!-- Mobile -->

<div class="col-md-6 mb-3">

<label class="form-label">
Mobile Number
</label>

<input
type="tel"
name="mobile"
class="form-control"
placeholder="9876543210"
required>

</div>

<!-- Hostel -->

<div class="col-md-6 mb-3">

<label class="form-label">
Hostel Name
</label>

<select
class="form-select"
name="hostel"
required>

<option value="">
Select Hostel
</option>

<?php
for($i=1;$i<=25;$i++){

echo "<option>KP-$i</option>";

}

for($i=1;$i<=23;$i++){

echo "<option>QC-$i</option>";

}
?>

</select>

</div>

<!-- Room -->

<div class="col-md-6 mb-3">

<label class="form-label">
Room Number
</label>

<input
type="text"
name="room"
class="form-control"
placeholder="Room No."
required>

</div>

<!-- Gender -->

<div class="col-md-6 mb-3">

<label class="form-label">
Gender
</label>

<select
class="form-select"
name="gender"
required>

<option value="">
Select Gender
</option>

<option>Male</option>

<option>Female</option>

<option>Other</option>

</select>

</div>

<!-- Password -->

<div class="col-md-6 mb-3">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Create Password"
required>

</div>

<!-- Confirm Password -->

<div class="col-md-12 mb-3">

<label class="form-label">
Confirm Password
</label>

<input
type="password"
name="confirm_password"
class="form-control"
placeholder="Confirm Password"
required>

</div>

<!-- Terms -->

<div class="col-md-12 mb-3">

<div class="form-check">

<input
class="form-check-input"
type="checkbox"
required>

<label class="form-check-label">

I agree to the Terms & Conditions

</label>

</div>

</div>

<!-- Register Button -->

<div class="col-md-12">

<div class="d-grid">

<button
type="submit"
name="register"
class="btn btn-primary btn-lg">

<i class="bi bi-person-plus-fill"></i>

Create Account

</button>

</div>

</div>

</div>

</form>

<hr>

<div class="text-center">

Already have an account?

<a href="login.php">

Login Here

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