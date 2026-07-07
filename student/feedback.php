<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: myComplaints.php");
    exit();
}

$complaint_id = intval($_GET['id']);
$student_id = $_SESSION['student_id'];

/* Check complaint belongs to logged in student
   and is resolved */

$check = mysqli_query($conn,"
SELECT *
FROM complaints
WHERE id='$complaint_id'
AND student_id='$student_id'
AND status='Resolved'
");

if(mysqli_num_rows($check)==0){

    echo "<script>
    alert('Invalid Complaint');
    window.location='myComplaints.php';
    </script>";

    exit();

}

/* Prevent duplicate feedback */

$already = mysqli_query($conn,"
SELECT *
FROM feedback
WHERE complaint_id='$complaint_id'
AND student_id='$student_id'
");

if(mysqli_num_rows($already)>0){

    echo "<script>
    alert('Feedback Already Submitted');
    window.location='myComplaints.php';
    </script>";

    exit();

}

if(isset($_POST['submit'])){

    $rating = intval($_POST['rating']);

    $comment = mysqli_real_escape_string(
        $conn,
        $_POST['comment']
    );

    mysqli_query($conn,"
    INSERT INTO feedback
    (complaint_id,student_id,rating,comment)
    VALUES
    ('$complaint_id','$student_id','$rating','$comment')
    ");

    echo "<script>

    alert('Thank You For Your Feedback');

    window.location='myComplaints.php';

    </script>";

}
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Feedback</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-warning">

<h3 class="text-center">

⭐ Complaint Feedback

</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">

Rating

</label>

<select
name="rating"
class="form-select"
required>

<option value="">Select Rating</option>

<option value="5">
⭐⭐⭐⭐⭐ Excellent
</option>

<option value="4">
⭐⭐⭐⭐ Good
</option>

<option value="3">
⭐⭐⭐ Average
</option>

<option value="2">
⭐⭐ Poor
</option>

<option value="1">
⭐ Very Poor
</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Comment

</label>

<textarea
name="comment"
class="form-control"
rows="5"
placeholder="Write your feedback..."
required></textarea>

</div>

<div class="d-grid">

<button
type="submit"
name="submit"
class="btn btn-warning btn-lg">

Submit Feedback

</button>

</div>

</form>

<br>

<a href="myComplaints.php"
class="btn btn-secondary w-100">

Back

</a>

</div>

</div>

</div>

</div>

</div>
<script src="js/theme.js"></script>
</body>

</html>