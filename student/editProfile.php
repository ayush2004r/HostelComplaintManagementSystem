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

if(isset($_POST['update'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $course = mysqli_real_escape_string($conn,$_POST['course']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $hostel = mysqli_real_escape_string($conn,$_POST['hostel']);
    $room = mysqli_real_escape_string($conn,$_POST['room']);
    $gender = mysqli_real_escape_string($conn,$_POST['gender']);
    $image = $row['profile_image'];

if(!empty($_FILES['profile']['name'])){

    $image = time()."_".$_FILES['profile']['name'];

    move_uploaded_file(
        $_FILES['profile']['tmp_name'],
        "../profile/".$image
    );

}

    $sql = "UPDATE students SET

    name='$name',
    course='$course',
    email='$email',
    mobile='$mobile',
    hostel='$hostel',
    room_number='$room',
    gender='$gender',
    profile_image='$image'

    WHERE id='$id'";

    if(mysqli_query($conn,$sql)){

        $_SESSION['student_name']=$name;

        echo "<script>
        alert('Profile Updated Successfully');
        window.location='profile.php';
        </script>";

    }
}

$result = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Profile</h3>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($row['name']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Course</label>

<input
type="text"
name="course"
class="form-control"
value="<?php echo htmlspecialchars($row['course']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($row['email']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Mobile</label>

<input
type="text"
name="mobile"
class="form-control"
value="<?php echo htmlspecialchars($row['mobile']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Hostel</label>

<input
type="text"
name="hostel"
class="form-control"
value="<?php echo htmlspecialchars($row['hostel']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Room Number</label>

<input
type="text"
name="room"
class="form-control"
value="<?php echo htmlspecialchars($row['room_number']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Gender</label>

<select
name="gender"
class="form-select">

<option <?php if($row['gender']=="Male") echo "selected"; ?>>Male</option>

<option <?php if($row['gender']=="Female") echo "selected"; ?>>Female</option>

<option <?php if($row['gender']=="Other") echo "selected"; ?>>Other</option>

</select>

</div>

<div class="col-12 mt-3">
<div class="col-md-12 mb-3">

<label class="form-label">

Profile Picture

</label>

<input
type="file"
name="profile"
class="form-control"
accept="image/*">

</div>    

<button
type="submit"
name="update"
class="btn btn-warning">

Update Profile

</button>

<a href="profile.php"
class="btn btn-secondary">

Cancel

</a>

</div>

</div>

</form>

</div>

</div>

</div>

</div>

</div>
<script src="js/theme.js"></script>
</body>

</html>