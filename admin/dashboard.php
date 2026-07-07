<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Dashboard Statistics
$totalStudents = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students"));

$totalComplaints = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM complaints"));

$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM complaints WHERE status='Pending'"));

$progress = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM complaints WHERE status='In Progress'"));

$resolved = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM complaints WHERE status='Resolved'"));
$electrical = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints WHERE category='Electrical'"));

$plumbing = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints WHERE category='Plumbing'"));

$wifi = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints WHERE category='Wi-Fi'"));

$cleaning = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints WHERE category='Cleaning'"));

$furniture = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints WHERE category='Furniture'"));

$others = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints WHERE category='Others'"));
// Current Month

$currentMonth = date("m");
$currentYear = date("Y");

// Complaints This Month

$monthlyComplaints = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM complaints
WHERE MONTH(created_at)='$currentMonth'
AND YEAR(created_at)='$currentYear'
")
);

// Resolved This Month

$monthlyResolved = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM complaints
WHERE status='Resolved'
AND MONTH(created_at)='$currentMonth'
AND YEAR(created_at)='$currentYear'
")
);

// Pending This Month

$monthlyPending = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM complaints
WHERE status='Pending'
AND MONTH(created_at)='$currentMonth'
AND YEAR(created_at)='$currentYear'
")
);
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="../css/dashboard.css">

</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

<div class="container">

<a class="navbar-brand fw-bold" href="#">

👨‍💼 Admin Panel

</a>

<div>

<a href="../index.php" class="btn btn-primary">

🏠 Home

</a>

<a href="logout.php" class="btn btn-danger">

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
<div class="container mt-5">

<h2 class="mb-4">

Welcome,
<?php echo htmlspecialchars($_SESSION['admin_username']); ?> 👋

</h2>

<p class="text-muted">

Manage complaints, students and monitor hostel activities.

</p>
<div class="row mt-4">

<div class="col-md-4 mb-4">

<div class="card shadow text-center border-0 bg-primary text-white">

<div class="card-body">

<h1><?php echo $totalStudents; ?></h1>

<h5>Students</h5>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow text-center border-0 bg-success text-white">

<div class="card-body">

<h1><?php echo $totalComplaints; ?></h1>

<h5>Total Complaints</h5>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card shadow text-center border-0 bg-warning">

<div class="card-body">

<h1><?php echo $pending; ?></h1>

<h5>Pending</h5>

</div>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="card shadow text-center border-0 bg-info text-white">

<div class="card-body">

<h1><?php echo $progress; ?></h1>

<h5>In Progress</h5>

</div>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="card shadow text-center border-0 bg-danger text-white">

<div class="card-body">

<h1><?php echo $resolved; ?></h1>

<h5>Resolved</h5>

</div>

</div>

</div>

</div>
<!-- <div class="card shadow border-0 mt-4">

<div class="card-header bg-dark text-white"> -->





<!-- Charts -->

<!-- Charts -->

<div class="container mt-5">

<div class="row">

<div class="col-md-6 mb-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h5>📊 Complaint Status</h5>

</div>

<div class="card-body">

<canvas id="statusChart"></canvas>

</div>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h5>📂 Complaint Categories</h5>

</div>

<div class="card-body">

<canvas id="categoryChart"></canvas>

</div>

</div>

</div>

</div>

</div>
<div class="card shadow mt-5">

<div class="card-header bg-info text-white">

<h4>

📅 Monthly Report

</h4>

</div>

<div class="card-body">

<div class="row text-center">

<div class="col-md-4">

<h2 class="text-primary">

<?php echo $monthlyComplaints; ?>

</h2>

<p>Total Complaints</p>

</div>

<div class="col-md-4">

<h2 class="text-success">

<?php echo $monthlyResolved; ?>

</h2>

<p>Resolved</p>

</div>

<div class="col-md-4">

<h2 class="text-danger">

<?php echo $monthlyPending; ?>

</h2>

<p>Pending</p>

</div>

</div>

</div>

</div>
<div class="card shadow mt-5">

<div class="card-header bg-dark text-white">

<h4>

🕒 Recent Complaint Activity

</h4>

</div>

<div class="card-body">

<table class="table table-hover">

<thead>

<tr>

<th>Student</th>

<th>Title</th>

<th>Status</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php

$recent = mysqli_query($conn,"
SELECT complaints.title,
complaints.status,
complaints.created_at,
students.name

FROM complaints

INNER JOIN students

ON complaints.student_id=students.id

ORDER BY complaints.id DESC

LIMIT 5
");

while($r=mysqli_fetch_assoc($recent))
{

?>

<tr>

<td>

<?php echo htmlspecialchars($r['name']); ?>

</td>

<td>

<?php echo htmlspecialchars($r['title']); ?>

</td>

<td>

<?php

if($r['status']=="Pending")
echo "<span class='badge bg-warning'>Pending</span>";

elseif($r['status']=="Resolved")
echo "<span class='badge bg-success'>Resolved</span>";

else
echo "<span class='badge bg-info'>In Progress</span>";

?>

</td>

<td>

<?php echo date("d M Y",strtotime($r['created_at'])); ?>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>


<div class="card shadow border-0 mt-4">

<div class="card-header bg-dark text-white">

<h5>⚡ Quick Actions</h5>

</div>

<div class="card-body text-center">

<a href="allComplaints.php"
class="btn btn-primary btn-lg me-3 mb-2">

📋 View Complaints

</a>

<a href="students.php"
class="btn btn-success btn-lg me-3 mb-2">

👨 Students

<a href="exportPDF.php"
class="btn btn-danger btn-lg me-2">

📄 Export PDF

</a>
<a href="exportStudentsExcel.php"
class="btn btn-success btn-lg">

<i class="bi bi-file-earmark-excel-fill"></i>

Export Excel

</a>
<a href="feedback.php"
class="btn btn-warning btn-lg me-2">

⭐ View Student Feedback

</a>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// Complaint Status Chart

new Chart(document.getElementById("statusChart"),{

type:"pie",

data:{

labels:["Pending","In Progress","Resolved"],

datasets:[{

data:[
<?php echo $pending;?>,
<?php echo $progress;?>,
<?php echo $resolved;?>
],

backgroundColor:[
"#ffc107",
"#0dcaf0",
"#198754"
]

}]

}

});

// Complaint Category Chart

new Chart(document.getElementById("categoryChart"),{

type:"doughnut",

data:{

labels:[
"Electrical",
"Plumbing",
"Wi-Fi",
"Cleaning",
"Furniture",
"Others"
],

datasets:[{

data:[
<?php echo $electrical;?>,
<?php echo $plumbing;?>,
<?php echo $wifi;?>,
<?php echo $cleaning;?>,
<?php echo $furniture;?>,
<?php echo $others;?>
],

backgroundColor:[
"#0d6efd",
"#198754",
"#ffc107",
"#dc3545",
"#6f42c1",
"#20c997"
]

}]

}

});

</script>

<script src="js/theme.js"></script>
</body>

</html>