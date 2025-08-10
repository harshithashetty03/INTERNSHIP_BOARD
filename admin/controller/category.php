<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {
  $title = $_POST['addtitle'];
  $caption = $_POST['addcaption'];
  $type = $_POST['type'];
  $picture = "uploads/categories/" . basename($_FILES['addpicture']['name']);
  move_uploaded_file($_FILES['addpicture']['tmp_name'], $picture);
  $stmt = $admin->ret("SELECT * FROM `category` WHERE `ct_name`='$title'");
  $number = $stmt->rowCount();
  if ($number > 0) {
    echo "<script>alert('Title already used');window.location='../add-category.php';</script>";
  } else {
    $stm = $admin->cud("INSERT INTO `category`( `ct_name`, `ct_caption`, `ct_picture`, `ct_type`,`ct_created_date`, `ct_status`) VALUES
     ('$title','$caption','$picture','$type',now(),'Active')", "saved");
    echo "<script>alert('New category inserted successfully');window.location='../view-categories.php';</script>";
  }
}
if (isset($_POST['update'])) {
  $title = $_POST['addtitle'];
  $caption = $_POST['addcaption'];
  $type = $_POST['type'];
  $ctid = $_POST['ctid'];
  $status = $_POST['status'];
  $picture = "uploads/categories/" . basename($_FILES['addpicture']['name']);
  move_uploaded_file($_FILES['addpicture']['tmp_name'], $picture);
  if ($picture=="uploads/categories/") {
    $stm = $admin->cud("UPDATE `category` SET `ct_name`='$title',`ct_caption`='$caption',`ct_type`='$type',`ct_updated_date`=now(),`ct_status`='$status' WHERE `ct_id`='$ctid'", "saved");
    echo "<script>alert('category updated successfully');window.location='../view-categories.php';</script>";
  }else{
    $stm = $admin->cud("UPDATE `category` SET `ct_name`='$title',`ct_caption`='$caption',`ct_picture`='$picture',`ct_type`='$type',`ct_updated_date`=now(),`ct_status`='$status' WHERE `ct_id`='$ctid'", "saved");
    echo "<script>alert('category updated successfully');window.location='../view-categories.php';</script>";
  }
}
?>
