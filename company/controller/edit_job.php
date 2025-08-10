<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {
    $title = $_POST['addtitle'];
    $caption = $_POST['addcaption'];
    $type=$_POST['type'];
    $picture="uploads/".basename($_FILES['addpicture']['name']);
 move_uploaded_file($_FILES['addpicture']['tmp_name'],$profile);
    $stmt = $admin->ret("SELECT * FROM `category` WHERE `ct_name`='$title'");
    $number = $stmt->rowCount();
    if ($number > 0) {
        echo "<script>alert('Title already used');window.location='../add-category.php';</script>";
    } else {
        $stm = $admin->cud("INSERT INTO `category`(`ct_name`,`ct_caption`,`ct_picture`,`ct_type`,`ct_created_date`, `ct_status`) 
        VALUES ('$title','$caption','$picture','$type',now(),'Active')", "saved");
    }
    echo "<script>alert('New category inserted successfully');window.location='../view-categories.php';</script>";
}
if (isset($_POST['update'])) {
    $ctid = $_POST['ctid'];
    $title = $_POST['addtitle'];
    $caption = $_POST['addcaption'];
    $status = $_POST['status'];
    $type=$_POST['type'];
    
    $stm = $admin->cud("UPDATE `category` SET `ct_name`='$title',`ct_caption`='$caption',`ct_type`='$type',`sc_updated_date`=now(),`sc_status`='$status' WHERE `ct_id`='$ctid'", "saved");
    echo "<script>alert('category updated successfully');window.location='../view-categories.php';</script>";
}
?>
