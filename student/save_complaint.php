
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['category'])) {

    $student_id = $_SESSION['student_id'];

    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $room = mysqli_real_escape_string($conn, $_POST['room']);

    $image = "";

    if (!empty($_FILES['image']['name'])) {

        $image = time() . "_" . $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/" . $image
        );
    }

    $sql = "INSERT INTO complaints
    (student_id, category, priority, title, description, room_number, image)
    VALUES
    ('$student_id','$category','$priority','$title','$description','$room','$image')";

      if (mysqli_query($conn, $sql)) {

    include("../includes/sendMail.php");

    $subject = "Complaint Registered Successfully";

    $message = "
    <h2>Hello " . $_SESSION['student_name'] . ",</h2>

    <p>Your complaint has been registered successfully.</p>

    <p><b>Category:</b> $category</p>

    <p><b>Title:</b> $title</p>

    <p><b>Status:</b> Pending</p>

    <br>

    <p>Thank you for using the Hostel Complaint Management System.</p>
    ";

    sendEmail(
        $_SESSION['student_email'],
        $_SESSION['student_name'],
        $subject,
        $message
    );

    echo "<script>
    alert('Complaint Registered Successfully');
    window.location='myComplaints.php';
    </script>";

} else {

    echo "<script>
    alert('Error while submitting complaint');
    window.history.back();
    </script>";

}
}
?>