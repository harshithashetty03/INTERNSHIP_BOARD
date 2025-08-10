<?php
include '../../config.php';
$admin=new Admin();
if(isset($_POST['update_company'])){
    $cid=$_POST['cid'];
    $status=$_POST['status'];
    $stmt=$admin->cud("UPDATE `company` SET  `c_updated_date`=now(),`c_status`='$status' WHERE `c_id`='$cid'","saved");
    echo "<script>alert('Company Information updated successfully!');window.location='../view_company.php';</script>";
}
?>