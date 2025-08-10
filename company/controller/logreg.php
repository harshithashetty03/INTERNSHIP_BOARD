<?php
include "../../config.php";
$admin=new Admin();
if( isset($_POST['register']))
{
  $name=$_POST['username'];
  $email=$_POST['email'];
  $password=$_POST['password'];
  $website=$_POST['website'];
  $location=$_POST['location'];
  $phone=$_POST['phone'];
  $empname=$_POST['empname'];
  $designation=$_POST['designation'];
  $department=$_POST['department'];
  $profile="uploads/".basename($_FILES['profile']['name']);
 move_uploaded_file($_FILES['profile']['tmp_name'],$profile);

 $stmt=$admin->ret("SELECT * FROM `company` WHERE `c_email`='$email'");
$number=$stmt->rowCount();
if($number>0){
  echo "<script>alert('Email already used');window.location='../index.php';</script>";
}else{
 $st=$admin->cud("INSERT INTO `company`( `c_name`, `c_email`, `c_password`, `c_website`, `c_location`, `c_phone`, `c_emp_name`, `c_designation`, `c_department`, `c_created_date`, `c_status`, `c_profile`) VALUES
  ('$name','$email','$password','$website','$location','$phone','$empname','$designation','$department',now(),'registered','$profile')","inserted");
  echo "<script>alert('Registration successful');window.location='../index.php';</script>";
}
}
if( isset($_POST['login']))
{
  $email=$_POST['email'];
  $password=$_POST['password']; 
  $stmt=$admin->ret("SELECT * FROM `company` WHERE `c_email`='$email' AND `c_password`='$password'");
  $row=$stmt->fetch(PDO::FETCH_ASSOC);
   $number=$stmt->rowCount();
  if($number>0){
    $cid=$row['c_id'];
    $_SESSION['c_id']=$cid;
    echo "<script>alert('Login successful');window.location='../dashboard.php';</script>";

  }else{
    echo "<script>alert('Login Failed');window.location='../index.php';</script>";
  }
}
?>