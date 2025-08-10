<?php
include '../config.php';
$admin = new Admin();
if (!isset($_SESSION['a_id'])) {
    header('Location:./index.php');
} else {
    $aid = $_SESSION['a_id'];
    $stmt = $admin->ret("SELECT * FROM `admin` where `a_id`='$aid'");
    $adminProfile = $stmt->fetch(PDO::FETCH_ASSOC);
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
                <div class="col-md-6 col-lg-12 order-2 mb-4">
                  <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                      <h5 class="card-title m-0 me-2"><b>Admin Profile</b></h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex" style="gap: 10%;">
                            <div class="w-100 "><div class="card h-100">
                              <?php if ($adminProfile['a_profile'] == "") { ?>
                                <img src="./assets/img/avatars/1.png" alt class="card-img-top" />
                                <?php } else { ?>
                                <img src="./controller/<?php echo $adminProfile['a_profile'] ?>" style="width:100%;height:400px;object-fit:cover" alt class="card-img-top" />
<?php } ?>
                            </div>
                        </div>
                        <div class="w-100 ">
                            <div class="card mb-4">
                                <h5 class="card-header">Update Profile</h5>
                                    <form action="./controller/profile.php" method="POST" enctype="multipart/form-data">
                                    <div class="card-body">
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label">Name</label>
                                            <input required
                                            
                                            name="adminname"
                                            type="text"
                                            class="form-control"
                                            id="defaultFormControlInput"
                                            placeholder=""
                                            aria-describedby="defaultFormControlHelp"
                                            value="<?php echo $adminProfile['a_name']; ?>"
                                            />
                        
                                        </div>
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label">Email</label>
                                            <input
                                            
                                            name="adminemail"
                                            type="email"
                                            class="form-control"
                                            id="defaultFormControlInput"
                                            placeholder=""
                                            aria-describedby="defaultFormControlHelp"
                                            value="<?php echo $adminProfile['a_email']; ?>"
                                            required
                                            />
                        
                                        </div>
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label">Profile Picture</label>
                                            <input
                                            
                                            name="adminpicture"
                                            type="file"
                                            class="form-control"
                                            id="defaultFormControlInput"
                                            placeholder=""
                                            aria-describedby="defaultFormControlHelp"
                                            value="<?php echo $adminProfile['a_profile']; ?>"
                                            
                                            />
                        
                                        </div>
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label">New Password</label>
                                            <input
                                            
                                            name="newpassword"
                                            type="text"
                                            class="form-control"
                                            id="defaultFormControlInput"
                                            placeholder=""
                                            aria-describedby="defaultFormControlHelp"
                                            />
                        
                                        </div>
                                        <div>
                                            <label for="defaultFormControlInput" class="form-label">Confirm Password</label>
                                            <input
                                            
                                            name="confirmpassword"
                                            type="password"
                                            class="form-control"
                                            id="defaultFormControlInput"
                                            placeholder=""
                                            aria-describedby="defaultFormControlHelp"
                                            />
                        
                                        </div>
                                        <div class="mt-3">
                                            <input
                                            
                                            name="update"
                                            type="submit"
                                            class="btn btn-primary w-100"
                                            />
                        
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>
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