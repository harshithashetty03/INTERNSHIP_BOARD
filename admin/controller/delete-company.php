<?php
include '../../config.php';
$admin = new Admin();
if(isset($_GET['c_id'])){
    $cid=$_GET['c_id'];
    $stmt=$admin->cud("DELETE FROM `company` WHERE `c_id`='$cid'","saved");
    echo "<script>alert('Company Information deleted successfully!');window.location='../view_company.php';</script>";
}
?>