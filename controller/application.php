<?php
include "../config.php";
$admin = new Admin();
if (isset($_POST['apply'])) {
    $sid=$_SESSION['s_id'];
    $pid = $_POST['pid'];
    $resume = "uploads/resume/" . basename($_FILES['resume']['name']);
    move_uploaded_file($_FILES['resume']['tmp_name'], $resume);

    $getType=$admin->ret("SELECT * FROM `posts` where p_id='$pid'");
    $type=$getType->fetch(PDO::FETCH_ASSOC);
    $postType=$type['p_type'];
    if ($postType=="Internship") {
        $st=$admin->cud("INSERT INTO `applyforinternship`( `s_id`,`api_resume`, `p_id`, `api_created_date`,`api_status`) 
        VALUES ('$sid','$resume','$pid',now(),'applied')","inserted");
        echo "<script>alert('Application sent successfully');window.location='../view-applications.php';</script>";
    }else{
        $st=$admin->cud("INSERT INTO `applyforjob`( `s_id`,`ap_resume`, `p_id`, `ap_created_date`,`ap_status`) 
        VALUES ('$sid','$resume','$pid',now(),'applied')","inserted");
        echo "<script>alert('Application sent successfully');window.location='../view-applications.php';</script>";

    }
}
