<?php
include './config.php';
$admin = new Admin();
if (isset($_SESSION['s_id'])) {
    $sid = $_SESSION['s_id'];
    $getStudent = $admin->ret("SELECT * FROM `student` where `s_id`='$sid'");
    $student = $getStudent->fetch(PDO::FETCH_ASSOC);

    if (isset($_GET['c_id'])) {
        $cid = $_GET['c_id'];
        $checkChat = $admin->ret("SELECT * FROM `chat` inner join `company` on company.c_id=chat.c_id where chat.c_id='$cid' and s_id='$sid'");
        $number = $checkChat->rowCount();
        if ($number == 0) {
            $insertChat = $admin->cud("INSERT INTO `chat`(`c_id`, `s_id`, `ch_created_date`, `ch_status`) VALUES ('$cid','$sid',now(),'started')", "saved");
        } else {
            $chat = $checkChat->fetch(PDO::FETCH_ASSOC);
            $chatId = $chat['ch_id'];
        }
    }
    if (isset($_POST['send'])) {
        $message = $_POST['message'];
        $chatId = $chat['ch_id'];
        $cid = $_GET['c_id'];
        $sid = $_SESSION['s_id'];
        $role = "sender";
        $status = "sent";

        $insertChat = $admin->ret("INSERT INTO `messages`(`ch_id`, `c_id`, `s_id`, `ms_role`, `ms_message`, `ms_date`, `ms_status`) 
        VALUES ('$chatId','$cid','$sid','$role','$message',now(),'$status')");
    }
} else {
    header('Location:./login.php');
}
?>

<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon-->
    <link rel="shortcut icon" href="img/fav.png">
    <!-- Author Meta -->
    <meta name="author" content="codepixer">
    <!-- Meta Description -->
    <meta name="description" content="">
    <!-- Meta Keyword -->
    <meta name="keywords" content="">
    <!-- meta character set -->
    <meta charset="UTF-8">
    <!-- Site Title -->
    <title>Job Listing</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
    <!--
			CSS
			============================================= -->
    <link rel="stylesheet" href="css/linearicons.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<body>

    <header id="header" id="home">
        <div class="container">
            <div class="row align-items-center justify-content-between d-flex">
                <div id="logo">
                <a href="index.php" style="font-size: 20px;text-transform:capitalize;color:white;font-weight:bolder"><img style="width:50px" src="img/logo.png" alt="" title="" />Odyssey</a>
                </div>
                <?php include './navbar.php'; ?>
                <!-- #nav-menu-container -->
            </div>
        </div>
    </header><!-- #header -->

    <!-- start banner Area -->
    <section class="banner-area relative" id="home">
        <div class="overlay overlay-bg"></div>
        <div class="container">
            <div class="row d-flex align-items-center justify-content-center">
                <div class="about-content col-lg-12">
                    <h1 class="text-white">
                        <!-- <?php echo $sub['sc_name']; ?> -->
                    </h1>
                    <p class="text-white link-nav"><a href="index.php">Home </a> <span class="lnr lnr-arrow-right"></span>
                        <!-- <a href="blog-home.html"> <?php echo $sub['sc_name']; ?></a></p> -->
                </div>
            </div>
        </div>
    </section>
    <!-- End banner Area -->
    <section class="post-area section-gap">
        <div class="container">
            <div class="row justify-content-center p-2 d-flex" style="background-color: #f9f9ff;">
                <div class="col-lg-4 sidebar">
                    <div class="single-slidebar">
                        <span class="fw-semibold d-block mb-1">Chats</span>
                        <?php
                            if (isset($_GET['c_id'])) {
                                $cid=$_GET['c_id'];
                        $getChats = $admin->ret("SELECT * FROM `chat` inner join `company` on company.c_id=chat.c_id inner join `student` on student.s_id=chat.s_id where chat.c_id='$cid'");
                            }else{
                                $sid=$_SESSION['s_id'];
                        $getChats = $admin->ret("SELECT * FROM `chat` inner join `company` on company.c_id=chat.c_id inner join `student` on student.s_id=chat.s_id where chat.s_id='$sid'");
                            }
                        while ($chats = $getChats->fetch(PDO::FETCH_ASSOC)) {
                            $postCount = $getChats->rowCount();
                        ?>
                            <!-- <h3 class="card-title mb-2"><?php echo $postCount; ?></h3> -->
                            <a href="./chat.php?c_id=<?php echo $chats['c_id']; ?>">
                                <div style="margin-top:10px;background-color: #dcddff;padding: 5px;;height:10vh;width:100%;display:flex;justify-content:center;align-items:center;border-radius:20px">
                                    <div style="height:10vh;width:20%;display:flex;justify-content:center;align-items:center">
                                        <img src="./company/controller/<?php echo $chats['c_profile']; ?>" style="width:50px;height:50px;border-radius:50%" alt="profile">
                                    </div>
                                    <div style="height:10vh;width:80%;display:flex;justify-content:flex-start;align-items:center">
                                        <p class="font-weight-bold"><?php echo $chats['c_name']; ?></p>
                                    </div>
                                </div>
                            </a>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-lg-8 post-list">
                    <div class="single-post d-flex flex-row">
                    <?php if (isset($_GET['c_id'])) {

$getChats = $admin->ret("SELECT * FROM `chat` inner join `company` on company.c_id=chat.c_id inner join `student` on student.s_id=chat.s_id where chat.c_id='$cid'");
$chats = $getChats->fetch(PDO::FETCH_ASSOC);
$chatId=$chats['ch_id'];
                         ?>
                        <div class="" style="width: 100%;height:100vh;border-radius:20px">
                            <div style="background-color:#d2d2d2;width: 100%;border-top-left-radius:20px;border-top-right-radius:20px;display:flex;justify-content:flex-start;align-items:center;gap:2%;padding: 5px;">
                                <div style="width:20%;display:flex;justify-content:center;align-items:center">
                                    <img style="width: 70px;height: 70px;object-fit:cover;border-radius:50%" src="./company/controller/<?php echo $chat['c_profile']; ?>" alt="profile">
                                </div>
                                <div style="display:flex;justify-content:flex-start;align-items:center;">
                                    <p style="font-weight: bold;"><?php echo $chats['c_name']; ?></p>
                                </div>
                                <div class="w-100" style="display:flex;justify-content:flex-end;align-items:center;">
                                    <a href="./chat.php" class="btn btn-secondary p-2 mr-2">
                                        Close
                                    </a>
                                </div>
                            </div>
                            <div style="width: 100%;overflow:auto;height:80vh;background-color:#eeeeee">
                                <div style="display:contents;justify-content:space-between;">
                                    <?php
                                    $getMessages = $admin->ret("SELECT * FROM `messages` where `ch_id`='$chatId'");
                                    $chatNumber = $getMessages->rowCount();
                                    if ($chatNumber > 0) {
                                        while ($message = $getMessages->fetch(PDO::FETCH_ASSOC)) {
                                            if ($message['ms_role'] == "sender") {
                                    ?>
                                                <div style="float:right;width: 50%;background-color:#eeffef;margin: 10px;border-radius:20px;padding:10px;font-weight:bold">
                                                    <small style="float: right;margin-top: 10px;"><?php echo $message['ms_date']; ?></small>
                                                    <p style="width: 100%;"><?php echo $message['ms_message']; ?></p>
                                                </div>
                                            <?php } else { ?>
                                                <div style="float:left;width: 50%;background-color:white;margin: 10px;border-radius:20px;padding:10px;font-weight:bold">
                                                    <small style="float: right;margin-top: 10px;"><?php echo $message['ms_date']; ?></small>
                                                    <p style="width: 100%;"><?php echo $message['ms_message']; ?></p>
                                                </div>
                                        <?php }
                                        }
                                    } else { ?>
                                        <div style="width: 100%;height:100vh;display:flex;justify-content:center;align-items:center">
                                            <p class="text-muted font-weight-bold">No messages found!</p>
                                        </div>
                                    <?php } ?>


                                </div>
                            </div>
                            <form action="./controller/chats.php?ch_id=<?php echo $chatId; ?>" method="post">
                            <input name="c_id" type="hidden" value="<?php echo $cid; ?>">
                                <div style="background-color:#d2d2d2;width: 100%;height:10vh;display:flex;padding: 5px;gap:2%;border-bottom-left-radius:10px;border-bottom-right-radius:10px">
                                    <div style="width: 90%;display:flex;justify-content:center;align-items:center"><input required style="border: none;height:8vh" placeholder="type your message here..." class="w-100 form-control" name="message" /></div>
                                    <div style="width: 10%;display:flex;justify-content:center;align-items:center"><button class="w-100 btn btn-primary p-2" name="send" type="submit">Send</button></div>
                                </div>
                            </form>
                        </div>
                        <?php }else{ ?>
                            <!-- <div class="col-lg-8 post-list"> -->
                    <!-- <div class="single-post d-flex flex-row"> -->
                        <div class="w-100" style="background-color:#8080802b;height: 100vh;display:flex;justify-content:center;align-items:center;border-radius:20px">
                            <p style="font-weight: bold;font-size:20px">Select a chat to start conversation</p>                            
                        <!-- </div> -->
                    <!-- </div> -->
                    <!-- Button trigger modal -->
                </div>
                <?php } ?>

                    </div>
                    <!-- Button trigger modal -->
                </div>
            </div>
        </div>
    </section>

    <!-- start footer Area -->
    <footer class="footer-area section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-3  col-md-12">
                    <div class="single-footer-widget">
                        <h6>Top Products</h6>
                        <ul class="footer-nav">
                            <li><a href="#">Managed Website</a></li>
                            <li><a href="#">Manage Reputation</a></li>
                            <li><a href="#">Power Tools</a></li>
                            <li><a href="#">Marketing Service</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6  col-md-12">
                    <div class="single-footer-widget newsletter">
                        <h6>Newsletter</h6>
                        <p>You can trust us. we only send promo offers, not a single spam.</p>
                        <div id="mc_embed_signup">
                            <form target="_blank" novalidate="true" action="https://spondonit.us12.list-manage.com/subscribe/post?u=1462626880ade1ac87bd9c93a&amp;id=92a4423d01" method="get" class="form-inline">

                                <div class="form-group row" style="width: 100%">
                                    <div class="col-lg-8 col-md-12">
                                        <input name="EMAIL" placeholder="Enter Email" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Email '" required="" type="email">
                                        <div style="position: absolute; left: -5000px;">
                                            <input name="b_36c4fd991d266f23781ded980_aefe40901a" tabindex="-1" value="" type="text">
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-12">
                                        <button class="nw-btn primary-btn">Subscribe<span class="lnr lnr-arrow-right"></span></button>
                                    </div>
                                </div>
                                <div class="info"></div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3  col-md-12">
                    <div class="single-footer-widget mail-chimp">
                        <h6 class="mb-20">Instragram Feed</h6>
                        <ul class="instafeed d-flex flex-wrap">
                            <li><img src="img/i1.jpg" alt=""></li>
                            <li><img src="img/i2.jpg" alt=""></li>
                            <li><img src="img/i3.jpg" alt=""></li>
                            <li><img src="img/i4.jpg" alt=""></li>
                            <li><img src="img/i5.jpg" alt=""></li>
                            <li><img src="img/i6.jpg" alt=""></li>
                            <li><img src="img/i7.jpg" alt=""></li>
                            <li><img src="img/i8.jpg" alt=""></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row footer-bottom d-flex justify-content-between">
                <p class="col-lg-8 col-sm-12 footer-text m-0 text-white">
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    Copyright &copy;<script>
                        document.write(new Date().getFullYear());
                    </script> All rights reserved | This template is made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                </p>
                <div class="col-lg-3 col-sm-12 footer-social">
                    <a href="#"><i class="fa fa-facebook"></i></a>
                    <a href="#"><i class="fa fa-twitter"></i></a>
                    <a href="#"><i class="fa fa-dribbble"></i></a>
                    <a href="#"><i class="fa fa-behance"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <!-- End footer Area -->

    <script src="js/vendor/jquery-2.2.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="js/vendor/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
    <script src="js/easing.min.js"></script>
    <script src="js/hoverIntent.js"></script>
    <script src="js/superfish.min.js"></script>
    <script src="js/jquery.ajaxchimp.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/parallax.min.js"></script>
    <script src="js/mail-script.js"></script>
    <script src="js/main.js"></script>
</body>

</html>