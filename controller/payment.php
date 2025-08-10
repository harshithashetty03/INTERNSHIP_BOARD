<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {
  $sid=$_SESSION['s_id'];
  $apid = $_POST['apid'];
  $tid = $_POST['tid'];
  $amt = $_POST['amt'];
  $camount=$amt*0.8;
  $aamount=$amt*0.2;
    $pay=$admin->cud("INSERT INTO `payment`(`py_date`, `api_id`, `py_amount`, `py_company_amountt`, `py_admin_amount`, `py_transaction_id`, `py_status`) 
    VALUES (now(),'$apid','$amt','$camount','$aamount','$tid','paid')","saved");
    echo "<script>alert('Payment Initiated successfully!');window.location='../view-payments.php';</script>";
}
?>