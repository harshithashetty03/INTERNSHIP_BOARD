<?php
include './config.php';
$admin = new Admin();
if (isset($_SESSION['s_id'])) {
    $sid = $_SESSION['s_id'];
    $getStudent = $admin->ret("SELECT * FROM `student` where `s_id`='$sid'");
    $student = $getStudent->fetch(PDO::FETCH_ASSOC);
}
if (isset($_GET['ct_id'])) {
    $ctid = $_GET['ct_id'];
    $getCategory = $admin->ret("SELECT * FROM `category` where `ct_id`='$ctid'");
    $category = $getCategory->fetch(PDO::FETCH_ASSOC);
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
                        <?php if (isset($_GET['ct_id'])) {
                            echo $category['ct_name'];
                        } ?>/ View Sub Categories
                    </h1>
                    <p class="text-white link-nav"><a href="index.php">Home </a> <span class="lnr lnr-arrow-right"></span> <a href=""> <?php if (isset($_GET['ct_id'])) {
                                                                                                                                            echo $category['ct_name'];
                                                                                                                                        } ?>View Sub Categories</a></p>
                </div>
            </div>
        </div>
    </section>
    <!-- End banner Area -->

    <!-- Start blog-posts Area -->
    <section class="blog-posts-area section-gap">
        <div class="container">
            <div class="row">

                <div class="col-lg-12 sidebar" style="display: flex;flex-wrap:wrap;gap:2%;justify-content:center">
                    <?php
                    $nn=0;
                    if (isset($_GET['ct_id'])) {
                        $getSubCategories = $admin->ret("SELECT * FROM `subcategory` where ct_id='$ctid'");
                    } elseif (isset($_GET['search'])) {
                        $searchTerm = $_GET['search'];
                        $getSubCategories = $admin->ret("SELECT * FROM `subcategory` where `sc_name` LIKE '%$searchTerm%'");
                        $n = $getSubCategories->rowCount();
                        if ($n == 0) {
                            $getCategories = $admin->ret("SELECT * FROM `category` where `ct_name` LIKE '%$searchTerm%'");
                            $nn=$getCategories->rowCount();
                        }
                    } else {
                        $getSubCategories = $admin->ret("SELECT * FROM `subcategory`");
                    }
                    $number = $getSubCategories->rowCount();
                    if ($number > 0) {
                        while ($subCategory = $getSubCategories->fetch(PDO::FETCH_ASSOC)) {
                    ?>
                            <div class="single-widget protfolio-widget col-lg-3">
                                <img src="img/o3.png" alt="">
                                <a href="./view-posts.php?sc_id=<?php echo $subCategory['sc_id']; ?>">
                                    <h4><?php echo $subCategory['sc_name']; ?></h4>
                                </a>
                                <p>
                                    <?php echo $subCategory['sc_caption']; ?>
                                </p>
                            </div>
                        <?php }
                    } elseif ($nn > 0) {
                        while ($category = $getCategories->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                            <div class="single-widget protfolio-widget col-lg-3">
                                <img src="img/o3.png" alt="">
                                <a href="./view-sub-categorie.php?ct_id=<?php echo $category['ct_id']; ?>">
                                    <h4><?php echo $category['ct_name']; ?></h4>
                                </a>
                                <p>
                                    <?php echo $category['ct_caption']; ?>
                                </p>
                            </div>
                        <?php }
                    } else { ?>

                        <h4>No result found!</h4>
                    <?php } ?>

                </div>
            </div>
        </div>
    </section>
    <!-- End blog-posts Area -->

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