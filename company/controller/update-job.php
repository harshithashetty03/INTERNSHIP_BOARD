<?php
include '../../config.php';
$admin = new Admin();
if (isset($_GET['ap_id'])) {
    $ap_id = $_GET['ap_id'];
    $status = $_GET['status'];
    $stm = $admin->cud("UPDATE `applyforjob` SET `ap_updated_date`=now(),`ap_status`='$status' WHERE `ap_id`='$ap_id'", "saved");
    echo "<script>alert('Application updated successfully');window.location='../view-job-applications.php';</script>";
}
?>
