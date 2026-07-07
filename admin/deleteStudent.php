<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "DELETE FROM students WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {

        echo "<script>
        alert('Student Deleted Successfully');
        window.location='students.php';
        </script>";

    } else {

        echo "<script>
        alert('Unable to Delete Student');
        window.location='students.php';
        </script>";

    }
} else {

    header("Location: students.php");
    exit();

}
?>