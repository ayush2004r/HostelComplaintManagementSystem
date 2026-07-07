<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../includes/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    mysqli_query($conn,"DELETE FROM complaints WHERE id='$id'");

    echo "<script>
    alert('Complaint Deleted Successfully');
    window.location='allComplaints.php';
    </script>";

}else{

    header("Location: allComplaints.php");
    exit();

}
?>