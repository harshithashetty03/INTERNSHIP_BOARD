<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['c_id'])) {
    header('Location:./index.php');
} else {
    $cid = $_SESSION['c_id'];
    $stmt = $admin->ret("SELECT * FROM `company` where `c_id`='$cid'");
    $companyProfile = $stmt->fetch(PDO::FETCH_ASSOC);
}


?>
<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="./assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Opportunities of odyssey</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="./assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="./assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="./assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="./assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="./assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="./assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="./assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="./assets/js/config.js"></script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <?php
        include './sidebar.php';
        ?>


        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <?php
            include './navbar.php';
            ?>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row">
                <!-- Transactions -->
                <section class="post-area section-gap">
        <div class="container">
            <div class="row justify-content-center p-2 d-flex" style="background-color: #f9f9ff;">
                <div class="col-lg-4 sidebar">
                    <div class="single-slidebar">
                        <span class="fw-semibold d-block mb-1">Chats</span>
                        <?php
                            // if (isset($_GET['c_id'])) {
                        $getChats = $admin->ret("SELECT * FROM `chat` inner join `company` on company.c_id=chat.c_id inner join `student` on student.s_id=chat.s_id where chat.c_id='$cid'");
                            // }
                            $postCount = $getChats->rowCount();
                            if ($postCount>0) {
                        while ($chats = $getChats->fetch(PDO::FETCH_ASSOC)) {
                            $sid=$chats['s_id'];
                        ?>
                            <!-- <h3 class="card-title mb-2"><?php echo $postCount; ?></h3> -->
                            <a href="./view-chats.php?ch_id=<?php echo $chats['ch_id']; ?>">
                                <div style="margin-top:10px;background-color: #dcddff;padding: 5px;;height:10vh;width:100%;display:flex;justify-content:center;align-items:center;border-radius:20px">
                                    <div style="height:10vh;width:20%;display:flex;justify-content:center;align-items:center">
                                        <img src="../controller/<?php echo $chats['s_profile']; ?>" style="width:50px;height:50px;border-radius:50%" alt="profile">
                                    </div>
                                    <div style="height:10vh;width:80%;display:flex;justify-content:flex-start;align-items:center">
                                        <p class="font-weight-bold"><?php echo $chats['s_name']; ?></p>
                                    </div>
                                </div>
                            </a>
                        <?php }}else{ ?>
                          <div style="background-color: #dcddff;height:100vh;width:100%;display:flex;justify-content:center;align-items:center;border-radius:20px">
                                    <!-- <div style="height:10vh;width:80%;display:flex;justify-content:flex-start;align-items:center"> -->
                                        <p class="font-weight-bold">No chats found!</p>
                                    <!-- </div> -->
                                </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-lg-8 post-list">
                <span class="fw-semibold d-block mb-1">Conversations</span>
                    <div class="single-post d-flex flex-row">
                    <?php if (isset($_GET['ch_id'])) {
                      
                      $chatId = $_GET['ch_id'];
                                      
                                    $getMessages = $admin->ret("SELECT * FROM `chat` inner join `student` on student.s_id=chat.s_id where `ch_id`='$chatId'");
                                    $message = $getMessages->fetch(PDO::FETCH_ASSOC);?>
                        <div class="" style="width: 100%;height:100vh;border-radius:20px">
                            <div style="background-color:#d2d2d2;width: 100%;border-top-left-radius:20px;border-top-right-radius:20px;display:flex;justify-content:flex-start;align-items:center;gap:2%;padding: 5px;">
                                <div style="width:20%;display:flex;justify-content:center;align-items:center">
                                    <img style="width: 70px;height: 70px;object-fit:cover;border-radius:50%" src="../controller/<?php echo $message['s_profile']; ?>" alt="profile">
                                </div>
                                <div style="display:flex;justify-content:flex-start;align-items:center;">
                                    <p style="font-weight: bold;"><?php echo $message['s_name']; ?></p>
                                </div>
                                <div class="w-100" style="display:flex;justify-content:flex-end;align-items:center;">
                                    <a href="./view-chats.php" class="btn btn-secondary p-2 mr-2">
                                        Close
                                    </a>
                                </div>
                            </div>
                            <div style="width: 100%;overflow:auto;height:80vh;background-color:#eeeeee">
                                <div style="display:contents;justify-content:space-between;">
                                    <?php
                                      // $sid = $_GET['s_id'];
                                      // $checkChat = $admin->ret("SELECT * FROM `chat` inner join `company` on company.c_id=chat.c_id where chat.c_id='$cid' and chat.s_id='$sid'");
                                      // $number = $checkChat->rowCount();
                                      //     $chat = $checkChat->fetch(PDO::FETCH_ASSOC);
                                          $chatId = $_GET['ch_id'];
                                      
                                    $getMessages = $admin->ret("SELECT * FROM `messages` where `ch_id`='$chatId'");
                                    $chatNumber = $getMessages->rowCount();
                                    if ($chatNumber > 0) {
                                        while ($message = $getMessages->fetch(PDO::FETCH_ASSOC)) {
                                            if ($message['ms_role'] == "sender") {
                                    ?>
                                                <div style="float:left;width: 50%;background-color:#eeffef;margin: 10px;border-radius:20px;padding:10px;font-weight:bold">
                                                    <small style="float: right;margin-top: 10px;"><?php echo $message['ms_date']; ?></small>
                                                    <p style="width: 100%;"><?php echo $message['ms_message']; ?></p>
                                                </div>
                                            <?php } else { ?>
                                                <div style="float:right;width: 50%;background-color:white;margin: 10px;border-radius:20px;padding:10px;font-weight:bold">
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
                            <input name="s_id" type="hidden" value="<?php echo $sid; ?>">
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
                <!--/ Transactions -->
              </div>
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <!-- <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                <div class="mb-2 mb-md-0">
                  ©
                  <script>
                    document.write(new Date().getFullYear());
                  </script>
                  , made with ❤️ by
                  <a href="https://themeselection.com" target="_blank" class="footer-link fw-bolder">ThemeSelection</a>
                </div>
                <div>
                  <a href="https://themeselection.com/license/" class="footer-link me-4" target="_blank">License</a>
                  <a href="https://themeselection.com/" target="_blank" class="footer-link me-4">More Themes</a>

                  <a
                    href="https://themeselection.com/demo/sneat-bootstrap-html-admin-template/documentation/"
                    target="_blank"
                    class="footer-link me-4"
                    >Documentation</a
                  >

                  <a
                    href="https://github.com/themeselection/sneat-html-admin-template-free/issues"
                    target="_blank"
                    class="footer-link me-4"
                    >Support</a
                  >
                </div>
              </div>
            </footer> -->
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="./assets/vendor/libs/jquery/jquery.js"></script>
    <script src="./assets/vendor/libs/popper/popper.js"></script>
    <script src="./assets/vendor/js/bootstrap.js"></script>
    <script src="./assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="./assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="./assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="./assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="./assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>