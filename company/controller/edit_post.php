<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['update'])) {
    
    $pid=$_POST['p_id'];
    $title = $_POST['addtitle'];
    $type = $_POST['type'];
    $picture="uploads/posts/".basename($_FILES['addpicture']['name']);
 move_uploaded_file($_FILES['addpicture']['tmp_name'],$picture);
    $caption = $_POST['addcaption'];
    $fees = $_POST['addfees'];
    $measure=$_POST['measure'];
    $duration=$_POST['duration'];
    $location=$_POST['addlocation'];
    $status=$_POST['status'];
    if ($picture=="uploads/posts/") {
    $stm = $admin->cud("UPDATE `posts` SET `p_title`='$title',`p_type`='$type',`p_caption`='$caption',`p_fees_or_salary`='$fees',`p_units_of_measure`='$measure',`p_duration`='$duration',`p_location`='$location',`p_updated_date`=now(),`p_status`='$status' WHERE `p_id`='$pid'", "saved");
    echo "<script>alert('post updated successfully');window.location='../view_post.php';</script>";
    }
    else{
        $stm = $admin->cud("UPDATE `posts` SET `p_title`='$title',`p_type`='$type',`p_caption`='$caption',`p_fees_or_salary`='$fees',`p_units_of_measure`='$measure',`p_duration`='$duration',`p_location`='$location',`p_image`='$picture',`p_updated_date`=now(),`p_status`='$status' WHERE `p_id`='$pid'", "saved");
    echo "<script>alert('post updated successfully');window.location='../view_post.php';</script>";
    }
}
// if (isset($_POST['update'])) {
//     $ctid = $_POST['ctid'];
//     $title = $_POST['addtitle'];
//     $caption = $_POST['addcaption'];
//     $status = $_POST['status'];
//     $type=$_POST['type'];
    
//     $stm = $admin->cud("UPDATE `category` SET `ct_name`='$title',`ct_caption`='$caption',`ct_type`='$type',`sc_updated_date`=now(),`sc_status`='$status' WHERE `ct_id`='$ctid'", "saved");
//     echo "<script>alert('category updated successfully');window.location='../view-categories.php';</script>";
// }

?>
