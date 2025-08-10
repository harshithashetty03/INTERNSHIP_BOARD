<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['update'])) {
  $aid=$_SESSION['a_id'];
    $name = $_POST['adminname'];
    $adminemail = $_POST['adminemail'];
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];
    $profile = "uploads/" . basename($_FILES['adminpicture']['name']);
    move_uploaded_file($_FILES['adminpicture']['tmp_name'], $profile);

      if($newpassword==$confirmpassword){
        if($newpassword==""){
          if($profile=="uploads/"){
            $updateAdminProfile=$admin->cud("UPDATE `admin` SET `a_name`='$name',`a_email`='$adminemail' where `a_id`='$aid'","saved");
            echo "<script>alert('Admin Profile updated successfully!');window.location='../profile.php';</script>";
          }else{
            $updateAdminProfile=$admin->cud("UPDATE `admin` SET `a_name`='$name',`a_email`='$adminemail',`a_profile`='$profile' where `a_id`='$aid'","saved");
            echo "<script>alert('Admin Profile updated successfully!');window.location='../profile.php';</script>";
          }
        }else{
          if($profile=="uploads/"){
            $updateAdminProfile=$admin->cud("UPDATE `admin` SET `a_name`='$name',`a_email`='$adminemail',`a_password`='$newpassword' where `a_id`='$aid'","saved");
            echo "<script>alert('Admin Profile updated successfully!');window.location='../profile.php';</script>";
          }else{
            $updateAdminProfile=$admin->cud("UPDATE `admin` SET `a_name`='$name',`a_email`='$adminemail',`a_profile`='$profile',`a_password`='$newpassword' where `a_id`='$aid'","saved");
            echo "<script>alert('Admin Profile updated successfully!');window.location='../profile.php';</script>";
          }
        }
      }else{
        echo "<script>alert('Password Does not match!');window.location='../profile.php';</script>";
      }
}
