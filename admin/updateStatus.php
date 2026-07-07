<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");
include("../includes/sendMail.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

if(isset($_POST['update'])){

    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE complaints
                        SET status='$status'
                        WHERE id='$id'");
    // Get student details

$query = mysqli_query($conn,"
SELECT students.name,
       students.email,
       complaints.title,
       complaints.status

FROM complaints

INNER JOIN students
ON complaints.student_id = students.id

WHERE complaints.id='$id'
");

$data = mysqli_fetch_assoc($query);

$subject = "Complaint Status Updated";

$message = "

<h2>Hello ".$data['name'].",</h2>

<p>Your complaint status has been updated by the Hostel Administration.</p>

<p><b>Complaint:</b> ".$data['title']."</p>

<p><b>New Status:</b> ".$data['status']."</p>

<br>

<p>Thank you.</p>

";

sendEmail(
$data['email'],
$data['name'],
$subject,
$message
);                    

    echo "<script>
    alert('Complaint Status Updated Successfully');
    window.location='allComplaints.php';
    </script>";
}

$result = mysqli_query($conn,"SELECT * FROM complaints WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<title>Update Complaint Status</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Update Complaint Status</h3>

</div>

<div class="card-body">

<form method="POST">

<label>Status</label>

<select name="status" class="form-select mb-3">

<option <?php if($row['status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option <?php if($row['status']=="In Progress") echo "selected"; ?>>
In Progress
</option>

<option <?php if($row['status']=="Resolved") echo "selected"; ?>>
Resolved
</option>

</select>

<button
type="submit"
name="update"
class="btn btn-success">

Update Status

</button>

<a href="allComplaints.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</div>

</div>
<script src="js/theme.js"></script>
</body>

</html>