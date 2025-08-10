<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {
    $title = $_POST['addtitle'];
    $caption = $_POST['addcaption'];
    $category = $_POST['category'];
    $stmt = $admin->ret("SELECT * FROM `subcategory` WHERE `sc_name`='$title'");
    $number = $stmt->rowCount();
    if ($number > 0) {
        echo "<script>alert('Title already used');window.location='../add_subcategory.php';</script>";
    } else {
        $stm = $admin->cud("INSERT INTO `subcategory`(`ct_id`, `sc_name`,`sc_caption`, `sc_created_date`, `sc_status`) 
        VALUES ('$category','$title','$caption',now(),'Active')", "saved");
    }
    echo "<script>alert('New sub category inserted successfully');window.location='../view_subcategory.php';</script>";
}
if (isset($_POST['update'])) {
    $scid = $_POST['scid'];
    $title = $_POST['addtitle'];
    $caption = $_POST['addcaption'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    $stm = $admin->cud("UPDATE `subcategory` SET `ct_id`='$category',`sc_name`='$title',`sc_caption`='$caption',`sc_updated_date`=now(),`sc_status`='$status' WHERE `sc_id`='$scid'", "saved");
    echo "<script>alert('sub category updated successfully');window.location='../view_subcategory.php';</script>";
}
