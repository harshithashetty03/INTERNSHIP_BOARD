<?php
include '../../config.php';
$admin=new Admin();
if(isset($_POST['update_student'])){
    $sid=$_POST['sid'];
    $status=$_POST['status'];
    $stmt=$admin->cud("UPDATE `student` SET  `s_updated_date`=now(),`s_status`='$status' WHERE `s_id`='$sid'","saved");
    echo "<script>alert('Student Information updated successfully!');window.location='../view_student.php';</script>";
}
?>