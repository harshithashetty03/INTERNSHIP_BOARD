<?php
include '../../config.php';
$admin = new Admin();
if(isset($_GET['s_id'])){
    $sid=$_GET['s_id'];
    $stmt=$admin->cud("DELETE FROM `student` WHERE `s_id`='$sid'","saved");
    echo "<script>alert('Student Information deleted successfully!');window.location='../view_student.php';</script>";
}
?>