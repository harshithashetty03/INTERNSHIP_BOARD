<?php
include "../config.php";
$admin=new Admin();
if(isset($_POST['signup']))
{
$name=$_POST['sname'];
$email=$_POST['email'];
$password=$_POST['password'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$college=$_POST['college'];
$clglocation=$_POST['clglocation'];
$profile="uploads/".basename($_FILES['profile']['name']);
 move_uploaded_file($_FILES['profile']['tmp_name'],$profile);
$idcard="uploads/ids/".basename($_FILES['idcard']['name']);
 move_uploaded_file($_FILES['idcard']['tmp_name'],$idcard);
$course=$_POST['course'];

$stmt=$admin->ret("SELECT * FROM `student` WHERE `s_email`='$email'");
$number=$stmt->rowCount();

if($number>0){
  echo "<script>alert('Email already used');window.location='../signup.php';</script>";

}else{
  $st=$admin->cud("INSERT INTO `student`( `s_name`, `s_email`, `s_password`, `s_phone`, `s_address`, `s_college`, `s_college_location`, `s_profile`, `s_id_card`,`s_course`, `s_created_date`,`s_status`) VALUES
  ('$name','$email','$password','$phone','$address','$college','$clglocation','$profile','$idcard','$course',now(),'registered')","inserted");
  echo "<script>alert('Registration successful');window.location='../login.php';</script>";
}
}
if( isset($_POST['signin']))
{
  $email=$_POST['email'];
  $password=$_POST['password']; 
  $stmt=$admin->ret("SELECT * FROM `student` WHERE `s_email`='$email' AND `s_password`='$password'");
  $number=$stmt->rowCount();
  if($number>0){
    $row=$stmt->fetch(PDO::FETCH_ASSOC);
    $sid=$row['s_id'];
    $_SESSION['s_id']=$sid;
    echo "<script>alert('Login successful');window.location='../index.php';</script>";

  }else{
    echo "<script>alert('Login Failed');window.location='../login.php';</script>";
  }
}
?>