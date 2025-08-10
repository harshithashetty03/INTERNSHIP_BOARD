<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['update'])) {
  $sid=$_SESSION['s_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $college = $_POST['college'];
    $clocation = $_POST['clocation'];
    $course = $_POST['course'];
    $address = $_POST['address'];
    $npass = $_POST['npass'];
    $cpass = $_POST['cpass'];
    $profile = "uploads/" . basename($_FILES['profile']['name']);
    move_uploaded_file($_FILES['profile']['tmp_name'], $profile);
      if($npass==$cpass){
        if($npass==""){
          if($profile=="uploads/"){
            $updateStudentProfile=$admin->cud("UPDATE `student` SET `s_name`='$name',`s_email`='$email',`s_phone`='$phone',`s_address`='$address',`s_college`='$college',`s_college_location`='$clocation',`s_course`='$course',`s_updated_date`=now() where `s_id`='$sid'","saved");
            echo "<script>alert('Student Profile updated successfully!');window.location='../view-profile.php';</script>";
          }else{
            $updateStudentProfile=$admin->cud("UPDATE `student` SET `s_name`='$name',`s_email`='$email',`s_phone`='$phone',`s_address`='$address',`s_college`='$college',`s_college_location`='$clocation',`s_profile`='$profile',`s_course`='$course',`s_profile`='$profile',`s_updated_date`=now() where `s_id`='$sid'","saved");
            echo "<script>alert('Student Profile updated successfully!');window.location='../view-profile.php';</script>";
          }
        }else{
          if($profile=="uploads/"){
            $updateStudentProfile=$admin->cud("UPDATE `student` SET `s_name`='$name',`s_email`='$email',`s_password`='$npass',`s_phone`='$phone',`s_address`='$address',`s_college`='$college',`s_college_location`='$clocation',`s_course`='$course',`s_password`='$npass',`s_updated_date`=now() where `s_id`='$sid'","saved");
            echo "<script>alert('Admin Profile updated successfully!');window.location='../view-profile.php';</script>";
          }else{
            $updateStudentProfile=$admin->cud("UPDATE `student` SET `s_name`='$name',`s_email`='$email',`s_password`='$npass',`s_phone`='$phone',`s_address`='$address',`s_college`='$college',`s_college_location`='$clocation',`s_profile`='$profile',`s_course`='$course',`s_profile`='$profile',`s_password`='$npass',`s_updated_date`=now() where `s_id`='$sid'","saved");
            echo "<script>alert('Admin Profile updated successfully!');window.location='../view-profile.php';</script>";
          }
        }
      }else{
        echo "<script>alert('Password Does not match!');window.location='../view-profile.php';</script>";
      }
}
