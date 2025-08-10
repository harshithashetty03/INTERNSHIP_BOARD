<?php
include "../../config.php";
$admin = new Admin();
if (isset($_POST['submit'])) {
    $cid=$_SESSION['c_id'];
    $title = $_POST['addtitle'];
    $type = $_POST['type'];
    $category = $_POST['subcategory'];
    $picture = "uploads/posts/" . basename($_FILES['picture']['name']);
    move_uploaded_file($_FILES['picture']['tmp_name'], $picture);
    $fees = $_POST['fees'];
    $measure = $_POST['measure'];
    $location = $_POST['location'];
    $caption = $_POST['addcaption'];
    $duration=$_POST['duration'];
    $salary = $_POST['salary'];

    $stmt = $admin->ret("SELECT * FROM `posts` WHERE `p_title`='$title'");
    $number = $stmt->rowCount();
    if ($number > 0) {
        echo "<script>alert('Post already used');window.location='../add_post.php';</script>";
    } else {
        $stm = $admin->cud("INSERT INTO `posts`( `c_id`, `sc_id`, `p_title`, `p_type`, `p_caption`, `p_fees_or_salary`, `p_units_of_measure`, `p_duration`, `p_location`, `p_image`, `p_created_date`,  `p_status`) 
        VALUES ('$cid','$category','$title','$type','$caption','$salary','$measure','$duration','$location','$picture',now(),'Active')", "saved");
    }
    echo "<script>alert('New post inserted successfully');window.location='../view_post.php';</script>";
}
if (isset($_POST['update'])) {
    
    $pid=$_POST['pid'];
    $cid=$_SESSION['c_id'];
    $title = $_POST['addtitle'];
    $type = $_POST['type'];
    $category = $_POST['subcategory'];
    $picture="uploads/posts/".basename($_FILES['addpicture']['name']);
 move_uploaded_file($_FILES['addpicture']['tmp_name'],$picture);
 $salary = $_POST['salary'];
    $measure=$_POST['measure'];
    $location=$_POST['addlocation'];
    $caption = $_POST['addcaption'];
    $duration=$_POST['duration'];
    $status=$_POST['status'];
    if ($picture=="uploads/posts/") {
    $stm = $admin->cud("UPDATE `posts` SET `c_id`='$cid',`sc_id`='$category',`p_title`='$title',`p_type`='$type',`p_caption`='$caption',`p_fees_or_salary`='$salary',`p_units_of_measure`='$measure',`p_duration`='$duration',`p_location`='$location',`p_updated_date`=now(),`p_status`='$status' WHERE `p_id`='$pid'", "saved");
     echo "<script>alert('post updated successfully');window.location='../view_post.php';</script>";
    }
    else{
        $stm = $admin->cud("UPDATE `posts` SET `c_id`='$cid',`sc_id`='$category',`p_title`='$title',`p_type`='$type',`p_caption`='$caption',`p_fees_or_salary`='$salary',`p_units_of_measure`='$measure',`p_duration`='$duration',`p_location`='$location',`p_image`='$picture',`p_updated_date`=now(),`p_status`='$status' WHERE `p_id`='$pid'", "saved");
     echo "<script>alert('post updated successfully');window.location='../view_post.php';</script>";
    
    }
}