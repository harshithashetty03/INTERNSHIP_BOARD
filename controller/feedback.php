<?php
include "../config.php";
$admin = new Admin();
if (isset($_POST['submit'])) {
    $sid=$_SESSION['s_id'];
    $apid = $_POST['apid'];
    $feedback = $_POST['feedback'];
    $submit=$admin->cud("INSERT INTO `feedback`(`api_id`, `f_feedback`, `f_date`) VALUES ('$apid','$feedback',now())","saved");
    echo "<script>alert('Feedback submitted successfully');window.location='../view-payments.php';</script>";

}?>