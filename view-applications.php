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
                        My Applications
                    </h1>
                    <p class="text-white link-nav"><a href="index.php">Home </a> <span class="lnr lnr-arrow-right"></span> <a href="#"> My Applications</a></p>
                </div>
            </div>
        </div>
    </section>
    <!-- End banner Area -->
    <section class="post-area section-gap">
        <div class="container">
            <div class="row justify-content-center d-flex">
                <div class="col-lg-12 post-list">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link w-50 active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Internship Applications</button>
                            <button class="nav-link w-50" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Job Applications</button>
                        </div>
                    </nav>
                    <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="table-dark">
                                        <th colspan="5" class="text-center">Internship Applications</th>
                                    </thead>
                                    <thead class="table-dark">
                                        <th>Date</th>
                                        <th>Role</th>
                                        <th>Company</th>
                                        <th colspan="2">Status</th>
                                    </thead>
                                    <tbody class="">
                                        <?php
                                        $getApplication = $admin->ret("SELECT * FROM `applyforinternship` inner join `posts` on posts.p_id=applyforinternship.p_id inner join company on company.c_id=posts.c_id where applyforinternship.s_id='$sid'");
                                        $number = $getApplication->rowCount();
                                        if ($number > 0) {
                                            while ($application = $getApplication->fetch(PDO::FETCH_ASSOC)) {
                                                $type = $application['p_type'];
                                                $status = $application['api_status'];
                                                $apiId = $application['api_id'];
                                        ?>
                                                <tr>
                                                    <td><?php echo $application['api_created_date']; ?></td>
                                                    <td><?php echo $application['p_title']; ?></td>
                                                    <td><?php echo $application['c_name']; ?></td>
                                                    <td>
                                                        <span class="text-primary" style="text-transform: capitalize;"><?php echo $application['api_status']; ?></span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $getPayments = $admin->ret("SELECT * FROM `payment` where api_id='$apiId'");
                                                        $numberOfPayment = $getPayments->rowCount();
                                                        if ($numberOfPayment==0) {
                                                        ?>
                                                        <span class="text-primary" style="text-transform: capitalize;"><?php if ($type == "Internship" && $application['api_status'] == "accepted") { ?>
                                                                <button class="btn btn-warning p-2 text-white" data-toggle="modal" data-target="#exampleModal<?php echo $application['api_id']; ?>">Pay</button>
                                                            <?php } ?></span>
                                                            <?php }?>
                                                    </td>
                                                </tr>
                                                <!-- Modal -->
                                                <div class="modal fade" id="exampleModal<?php echo $application['api_id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Pay for <?php echo $application['p_title']; ?> [ <?php echo $type; ?> ]</h5>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                    <span aria-hidden="true">&times;</span>
                                                                </button>
                                                            </div>
                                                            <form action="./controller/payment.php" method="post" enctype="multipart/form-data">
                                                                <div class="modal-body">
                                                                    <div>
                                                                        <img src="./img/upi.jpg" style="width:100%;height:50vh;object-fit:contain" alt="upi">
                                                                    </div>
                                                                    <small>Amount</small>
                                                                    <input name="amt" type="number" readonly class="form-control" value="<?php echo $application['p_fees_or_salary']; ?>">
                                                                    <small>Transaction ID</small>
                                                                    <input required name="tid" type="text" class="form-control" placeholder="Enter transaction ID here">
                                                                    <input name="apid" type="hidden" value="<?php echo $application['api_id']; ?>" class="form-control">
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
                        <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="table-dark">
                                        <th colspan="4" class="text-center">Job Applications</th>
                                    </thead>
                                    <thead class="table-dark">
                                        <th>Date</th>
                                        <th>Role</th>
                                        <th>Company</th>
                                        <th>Status</th>
                                    </thead>
                                    <tbody class="">
                                        <?php
                                        $getApplication = $admin->ret("SELECT * FROM `applyforjob` inner join `posts` on posts.p_id=applyforjob.p_id inner join company on company.c_id=posts.c_id where applyforjob.s_id='$sid'");
                                        $number = $getApplication->rowCount();
                                        if ($number > 0) {
                                            while ($application = $getApplication->fetch(PDO::FETCH_ASSOC)) {
                                        ?>
                                                <tr>
                                                    <td><?php echo $application['ap_created_date']; ?></td>
                                                    <td><?php echo $application['p_title']; ?></td>
                                                    <td><?php echo $application['c_name']; ?></td>
                                                    <td>
                                                        <span class="text-primary" style="text-transform: capitalize;"><?php echo $application['ap_status']; ?></span>
                                                    </td>
                                                </tr>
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