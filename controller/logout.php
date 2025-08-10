<?php 
include '../config.php';
$admin = new Admin();
if(isset($_SESSION['s_id'])){
    session_destroy();
    unset($_SESSION['s_id']);
    echo "<script>alert('Logout successfull');window.location='../login.php';</script>";
}
?>