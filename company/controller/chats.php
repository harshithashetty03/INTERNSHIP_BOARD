<?php
include '../../config.php';
$admin = new Admin();
if (isset($_POST['send'])) {
    $message = $_POST['message'];
    $chatId = $_GET['ch_id'];
    $cid = $_SESSION['c_id'];
    $sid = $_POST['s_id'];
    $role = "receiver";
    $status = "sent";
  
    $insertChat = $admin->ret("INSERT INTO `messages`(`ch_id`, `c_id`, `s_id`, `ms_role`, `ms_message`, `ms_date`, `ms_status`) 
    VALUES ('$chatId','$cid','$sid','$role','$message',now(),'$status')");
    echo "<script>window.location='../view-chats.php?ch_id=$chatId';</script>";
  }
  ?>