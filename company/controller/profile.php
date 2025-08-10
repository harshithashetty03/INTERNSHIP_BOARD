<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['update'])) {
  $cid=$_SESSION['c_id'];
    $name = $_POST['name'];
    $web = $_POST['web'];
    $phone = $_POST['phone'];
    $emp_name = $_POST['emp_name'];
    $location = $_POST['location'];
    $designation = $_POST['designation'];
    $department = $_POST['department'];
    $companyemail = $_POST['email'];
    $npass = $_POST['npass'];
    $cpass = $_POST['cpass'];
    $profile = "uploads/" . basename($_FILES['profile']['name']);
    move_uploaded_file($_FILES['profile']['tmp_name'], $profile);

      if($npass==$cpass){
        if($npass==""){
          if($profile=="uploads/"){
            $updateCompanyProfile=$admin->cud("UPDATE `company` SET `c_name`='$name',`c_email`='$companyemail',`c_website`='$web',`c_location`='$location',`c_phone`='$phone',`c_emp_name`='$emp_name',`c_designation`='$designation',`c_department`='$department',`c_updated_date`=now() where `c_id`='$cid'","saved");
            echo "<script>alert('Company Profile updated successfully!');window.location='../profile.php';</script>";
          }else{
            $updateCompanyProfile=$admin->cud("UPDATE `company` SET `c_name`='$name',`c_email`='$companyemail',`c_website`='$web',`c_location`='$location',`c_phone`='$phone',`c_emp_name`='$emp_name',`c_designation`='$designation',`c_department`='$department',`c_updated_date`=now(),`c_profile`='$profile' where `c_id`='$cid'","saved");
            echo "<script>alert('Company Profile updated successfully!');window.location='../profile.php';</script>";
          }
        }else{
          if($profile=="uploads/"){
            $updateCompanyProfile=$admin->cud("UPDATE `company` SET `c_name`='$name',`c_email`='$companyemail',`c_password`='$npass',`c_website`='$web',`c_location`='$location',`c_phone`='$phone',`c_emp_name`='$emp_name',`c_designation`='$designation',`c_department`='$department',`c_updated_date`=now() where `c_id`='$cid'","saved");
            echo "<script>alert('Company Profile updated successfully!');window.location='../profile.php';</script>";
          }else{
            $updateCompanyProfile=$admin->cud("UPDATE `company` SET `c_name`='$name',`c_email`='$companyemail',`c_password`='$npass',`c_website`='$web',`c_location`='$location',`c_phone`='$phone',`c_emp_name`='$emp_name',`c_designation`='$designation',`c_department`='$department',`c_updated_date`=now(),`c_profile`='$profile' where `c_id`='$cid'","saved");
            echo "<script>alert('Company Profile updated successfully!');window.location='../profile.php';</script>";
          }
        }
      }else{
        echo "<script>alert('Password Does not match!');window.location='../profile.php';</script>";
      }
}
