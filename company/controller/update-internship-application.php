<?php
include '../../config.php';
$admin = new Admin();
if (isset($_GET['api_id'])) {
    $api_id = $_GET['api_id'];
    $status = $_GET['status'];
    $stm = $admin->cud("UPDATE `applyforinternship` SET `api_updated_date`=now(),`api_status`='$status' WHERE `api_id`='$api_id'", "saved");
    echo "<script>alert('Application updated successfully');window.location='../view-internship-applications.php';</script>";
}
?>
