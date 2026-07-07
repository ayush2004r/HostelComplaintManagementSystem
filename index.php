<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("includes/db.php");
?>
<?php

$totalStudents = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM students"));

$totalComplaints = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints"));

$pendingComplaints = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints
WHERE status='Pending'"));

$resolvedComplaints = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM complaints
WHERE status='Resolved'"));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Complaint Management System</title>

    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Header -->
  <!-- Header -->
<header>

    <h1 class="text-center mt-3">🏠 Hostel Complaint Management System</h1>

    <p class="text-center">Fast • Easy • Secure Complaint Management</p>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">

        <div class="container">

            <a class="navbar-brand fw-bold" href="index.php">
                🏠 Hostel CMS
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>

                 <?php if(isset($_SESSION['student_id'])){ ?>

<li class="nav-item">
    <a class="btn btn-info text-white ms-2" href="student/profile.php">
        Profile
    </a>
</li>

<li class="nav-item">
    <a class="btn btn-danger ms-2" href="logout.php">
        Logout
    </a>
</li>

<?php } else { ?>

<li class="nav-item dropdown ms-2">

    <button class="btn btn-danger dropdown-toggle"
            data-bs-toggle="dropdown">

        🔐 Login

    </button>

    <ul class="dropdown-menu dropdown-menu-end" style="min-width:260px;">

        <li>
            <a class="dropdown-item" href="login.php">
                👨‍🎓 Student Login
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="admin/login.php">
                👨‍💼 Admin Login
            </a>
        </li>

    </ul>

</li>

<li class="nav-item">
    <a class="btn btn-success ms-2" href="register.php">
        Register
    </a>
</li>

<?php } ?>

                </ul>

            </div>

        </div>

    </nav>

</header>
   <!-- Bootstrap Carousel -->

<div id="hostelCarousel" class="carousel slide" data-bs-ride="carousel">

    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#hostelCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#hostelCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#hostelCarousel" data-bs-slide-to="2"></button>
    </div>

    <!-- Images -->
    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="images/images.jpeg" class="d-block w-100" height="500" alt="Hostel Building">
            <div class="carousel-caption d-none d-md-block">
                <h2>Welcome to Hostel Complaint Management System</h2>
                <p>Fast, Secure & Transparent Complaint Resolution</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="images/images1.jpeg" class="d-block w-100" height="500" alt="Hostel Room">
            <div class="carousel-caption d-none d-md-block">
                <h2>Raise Complaints Easily</h2>
                <p>Submit and track complaints online anytime.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="images/images2.jpg" class="d-block w-100" height="500" alt="Hostel Campus">
            <div class="carousel-caption d-none d-md-block">
                <h2>Quick Resolution</h2>
                <p>Stay updated with real-time complaint status.</p>
            </div>
        </div>

    </div>

    <!-- Previous Button -->
    <button class="carousel-control-prev" type="button"
        data-bs-target="#hostelCarousel"
        data-bs-slide="prev">

        <span class="carousel-control-prev-icon"></span>

    </button>

    <!-- Next Button -->
    <button class="carousel-control-next" type="button"
        data-bs-target="#hostelCarousel"
        data-bs-slide="next">

        <span class="carousel-control-next-icon"></span>

    </button>

</div>
    <main>
        <!-- Hero Section -->
<section class="hero py-5">

    <div class="container">

        <div class="row align-items-center">

            <!-- Left Side -->
            <div class="col-lg-6">

                 <?php if(isset($_SESSION['student_name'])){ ?>

<h1 class="display-4 fw-bold">
Welcome,
<?php echo htmlspecialchars($_SESSION['student_name']); ?> 👋
</h1>

<p class="lead mt-4">
Manage your hostel complaints easily.
Track complaint status and receive real-time updates.
</p>

<?php } else { ?>

<h1 class="display-4 fw-bold">
Hostel Complaint Management System
</h1>

<?php } ?>

                <p class="lead mt-4">
                    Report hostel issues anytime, anywhere.
                    Submit complaints, upload images, track complaint status,
                    and receive real-time updates—all in one place.
                </p>

                <div class="mt-4">

                   <?php if(isset($_SESSION['student_id'])){ ?>

<a href="student/newComplaint.php"
class="btn btn-primary btn-lg me-3">

📝 Register Complaint

</a>

<a href="student/myComplaints.php"
class="btn btn-success btn-lg">

📋 My Complaints

</a>

<?php } else { ?>

<a href="register.php"
class="btn btn-primary btn-lg me-3">

Register

</a>

<a href="login.php"
class="btn btn-outline-primary btn-lg">

Login

</a>


<button
id="themeToggle"
class="btn btn-outline-light ms-2">

🌙 Dark

</button>
<?php } ?>

</div>
</div>
            <!-- Right Side -->
            <div class="col-lg-6 text-center">

                <img src="images/image4.jpg"
                     class="img-fluid rounded shadow"
                     alt="Hostel">

            </div>

        </div>

    </div>
<?php if(isset($_SESSION['student_id'])){ ?>

<?php } ?>
    <!-- Features Section -->
<section id="features" class="py-5">

    <div class="container">

        <h2 class="text-center mb-5 fw-bold text-primary">
            ✨ Our Features
        </h2>

        <div class="row justify-content-center g-4">

            <div class="col-6 col-md-3">
                <div class="feature-box">
                    <div class="feature-icon">📝</div>
                    <h5>Register</h5>
                    <p>Submit complaints online</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="feature-box">
                    <div class="feature-icon">📊</div>
                    <h5>Track</h5>
                    <p>Check complaint status</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="feature-box">
                    <div class="feature-icon">👨‍💼</div>
                    <h5>Admin</h5>
                    <p>Manage complaints</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="feature-box">
                    <div class="feature-icon">🛠️</div>
                    <h5>Staff</h5>
                    <p>Resolve issues</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="feature-box">
                    <div class="feature-icon">📷</div>
                    <h5>Upload</h5>
                    <p>Add complaint images</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="feature-box">
                    <div class="feature-icon">🔔</div>
                    <h5>Notify</h5>
                    <p>Instant updates</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="feature-box">
                    <div class="feature-icon">⭐</div>
                    <h5>Feedback</h5>
                    <p>Rate our service</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="feature-box">
                    <div class="feature-icon">🔒</div>
                    <h5>Secure</h5>
                    <p>Safe login system</p>
                </div>
            </div>

        </div>

    </div>

</section>

        <!-- Statistics -->
  <!-- Statistics Section -->
<section class="py-5 bg-primary text-white">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">📊 System Statistics</h2>
            <p>Our achievements in hostel complaint management</p>
        </div>

        <div class="row justify-content-center">

        <div class="col-lg-3 col-md-3 col-6 mb-3">

<div class="stat-card text-center">

<h1>🎓</h1>

<h2><?php echo $totalStudents; ?></h2>

<p>Students</p>

</div>

</div>

<div class="col-lg-3 col-md-3 col-6 mb-3">

<div class="stat-card text-center">

<h1>📝</h1>

<h2><?php echo $totalComplaints; ?></h2>

<p>Total Complaints</p>

</div>

</div>

<div class="col-lg-3 col-md-3 col-6 mb-3">

<div class="stat-card text-center">

<h1>🟡</h1>

<h2><?php echo $pendingComplaints; ?></h2>

<p>Pending</p>

</div>

</div>

<div class="col-lg-3 col-md-3 col-6 mb-3">

<div class="stat-card text-center">

<h1>🟢</h1>

<h2><?php echo $resolvedComplaints; ?></h2>

<p>Resolved</p>

</div>

</div>
</section>
        <!-- Complaint Categories -->
<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">📂 Complaint Categories</h2>
            <p class="text-muted">Choose the appropriate category while submitting your complaint.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card text-center shadow border-0 p-4 h-100">
                    <h1>💡</h1>
                    <h4>Electrical</h4>
                    <p>Lights, fans, switches, power supply and electrical issues.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow border-0 p-4 h-100">
                    <h1>🚿</h1>
                    <h4>Plumbing</h4>
                    <p>Water leakage, taps, bathrooms and drainage problems.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow border-0 p-4 h-100">
                    <h1>📶</h1>
                    <h4>Wi-Fi</h4>
                    <p>Internet connectivity and network-related issues.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow border-0 p-4 h-100">
                    <h1>🧹</h1>
                    <h4>Cleaning</h4>
                    <p>Room cleaning and housekeeping complaints.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow border-0 p-4 h-100">
                    <h1>🪑</h1>
                    <h4>Furniture</h4>
                    <p>Broken beds, tables, chairs and cupboards.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow border-0 p-4 h-100">
                    <h1>🛠️</h1>
                    <h4>Others</h4>
                    <p>Any other hostel-related maintenance issues.</p>
                </div>
            </div>

        </div>

    </div>

</section>

        <!-- Why Choose -->
     <!-- Why Choose Us -->

<section class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold text-primary">🌟 Why Choose Us?</h2>

            <p class="text-muted">
                Making hostel complaint management easier and faster.
            </p>

        </div>

        <div class="row text-center g-4">

            <div class="col-md-4">

                <div class="card shadow border-0 p-4 h-100">

                    <h1>⚡</h1>

                    <h4>Fast Resolution</h4>

                    <p>
                        Complaints are assigned immediately for quicker action.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow border-0 p-4 h-100">

                    <h1>🔒</h1>

                    <h4>Secure Platform</h4>

                    <p>
                        Safe login for Students, Staff and Administrators.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow border-0 p-4 h-100">

                    <h1>📊</h1>

                    <h4>Real-Time Tracking</h4>

                    <p>
                        Monitor complaint status from submission to completion.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
        <!-- Testimonials -->
      <!-- Testimonials -->

<section class="py-5 bg-light">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold text-primary">💬 Student Testimonials</h2>

            <p class="text-muted">
                What our students say about the system.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card shadow border-0 p-4 h-100 text-center">

                    <img src="https://i.pravatar.cc/100?img=12"
                         class="rounded-circle mx-auto mb-3"
                         width="90">

                    <h5>Rahul Sharma</h5>

                    <p class="text-warning">★★★★★</p>

                    <p>
                        My electrical complaint was resolved within one day.
                        The system is simple and easy to use.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow border-0 p-4 h-100 text-center">

                    <img src="https://i.pravatar.cc/100?img=20"
                         class="rounded-circle mx-auto mb-3"
                         width="90">

                    <h5>Priya Das</h5>

                    <p class="text-warning">★★★★★</p>

                    <p>
                        I loved the real-time complaint tracking feature.
                        Everything is transparent.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow border-0 p-4 h-100 text-center">

                    <img src="https://i.pravatar.cc/100?img=5"
                         class="rounded-circle mx-auto mb-3"
                         width="90">

                    <h5>Arjun Patel</h5>

                    <p class="text-warning">★★★★★</p>

                    <p>
                        Very professional complaint management system.
                        Highly recommended for every hostel.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
      <!-- Contact Section -->
<section id="contact">

    <h2>📞 Contact Us</h2>

    <div class="card-container">

        <div class="card">
            <h3>🏢 Hostel Office</h3>
            <p>KIIT University Hostel</p>
        </div>

        <div class="card">
            <h3>👦 Boys' Hostel Helpline</h3>
            <p>📞 +91-81143-77685</p>
        </div>

        <div class="card">
            <h3>👧 Girls' Hostel Helpline</h3>
            <p>📞 +91-81143-79369</p>
        </div>

        <div class="card">
            <h3>📧 Email Support</h3>
            <p>hostel@kiit.ac.in</p>
        </div>

    </div>

</section>

    </main>

    <!-- Footer -->
<footer>

    <p>&copy; 2026 Hostel Complaint Management System</p>

    <p>Developed by <strong>Ayush Raj</strong></p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/theme.js"></script>
</body>
</html>