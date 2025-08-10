<?php
include './config.php';
$admin = new Admin();
if (isset($_SESSION['s_id'])) {
    $sid = $_SESSION['s_id'];
    $getStudent = $admin->ret("SELECT * FROM `student` where `s_id`='$sid'");
    $student = $getStudent->fetch(PDO::FETCH_ASSOC);
} else {
    header("Location:./login.php");
}
// $scid = $_GET['sc_id'];
// $getSub = $admin->ret("SELECT * FROM `subcategory` where `sc_id`='$scid'");
// $sub = $getSub->fetch(PDO::FETCH_ASSOC);
// $ctid = $sub['ct_id'];
// $scid = $sub['sc_id'];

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
                        Payment History
                    </h1>
                    <p class="text-white link-nav"><a href="index.php">Home </a> <span class="lnr lnr-arrow-right"></span> <a href="#"> Payment History</a></p>
                </div>
            </div>
        </div>
    </section>
    <!-- End banner Area -->
    <section class="post-area section-gap">
        <div class="container">
            <div class="row justify-content-center d-flex">
                <div class="col-lg-12 post-list">
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-dark">
                                <th colspan="6" class="text-center">Payments</th>
                            </thead>
                            <thead class="table-dark">
                                <th>Date</th>
                                <th>Role</th>
                                <th>Company</th>
                                <th>Amount</th>
                                <th colspan="2">Status</th>
                            </thead>
                            <tbody class="">
                                <?php
                                $getPayments = $admin->ret("SELECT * FROM `payment` inner join `applyforinternship` on applyforinternship.api_id=payment.api_id inner join `posts` on posts.p_id=applyforinternship.p_id inner join company on company.c_id=posts.c_id where applyforinternship.s_id='$sid'");
                                $number = $getPayments->rowCount();
                                if ($number > 0) {
                                    while ($payment = $getPayments->fetch(PDO::FETCH_ASSOC)) {
                                        $type = $payment['p_type'];
                                        $status = $payment['api_status'];
                                ?>
                                        <tr>
                                            <td><?php echo $payment['py_date']; ?></td>
                                            <td><?php echo $payment['p_title']; ?> <?php echo $type; ?></td>
                                            <td><?php echo $payment['c_name']; ?></td>
                                            <td><?php echo $payment['py_amount']; ?></td>
                                            <td>
                                                <span class="text-primary" style="text-transform: capitalize;"><?php echo $payment['py_status']; ?></span>
                                            </td>
                                            <td>
                                                <span class="text-primary" style="text-transform: capitalize;"><?php if ($payment['py_status'] == "completed") { ?>
                                                        <button class="btn btn-warning p-2 text-white" data-toggle="modal" data-target="#exampleModal<?php echo $payment['py_id']; ?>">Feedback</button>
                                                    <?php } ?></span>
                                            </td>
                                        </tr>
                                        <!-- Modal -->
                                        <div class="modal fade" id="exampleModal<?php echo $payment['py_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Feedback for <?php echo $payment['p_title']; ?> [ <?php echo $type; ?> ]</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="./controller/feedback.php" method="post" enctype="multipart/form-data">
                                                        <div class="modal-body">
                                                            <small>Feedback</small>
                                                            <textarea required name="feedback" class="form-control" placeholder="Enter feedback here"></textarea>
                                                            <input name="apid" type="hidden" value="<?php echo $payment['api_id']; ?>" class="form-control">
                                                        </div>
                                                        <div class="modal-footer">
                                                            <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                                                            <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <th>No record found!</th>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- start footer Area -->
    <?php
    include './footer.php';
    ?>
    <!-- End footer Area -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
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