<?php
include '../../config.php';
$admin = new Admin();
if (isset($_GET['py_id'])) {
    $py_id = $_GET['py_id'];
    $status = $_GET['status'];
    $stm = $admin->cud("UPDATE `payment` SET `py_updated_date`=now(),`py_status`='$status' WHERE `py_id`='$py_id'", "saved");
    echo "<script>alert('Payment status updated successfully');window.location='../view-payments.php';</script>";
}
?>
