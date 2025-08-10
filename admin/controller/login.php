<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $stmt = $admin->ret("SELECT * FROM `admin` WHERE `a_email`='$email' AND `a_password`='$password'");
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  $number = $stmt->rowCount();
  if ($number > 0) {
    $aid = $row['a_id'];
    $_SESSION['a_id'] = $aid;
    //global variable can call it anywhere
    echo "<script>alert('Login successful');window.location='../dashboard.php';</script>";
  } else {
    echo "<script>alert('Login Failed');window.location='../index.php';</script>";
  }
}
