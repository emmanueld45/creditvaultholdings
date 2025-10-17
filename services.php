<?php
session_start();

include 'classes/database.class.php';
include 'classes/admin.class.php';
include 'classes/users.class.php';


?>
<!doctype html>





<html lang="en">

<!-- services.php  07:33:17 GMT -->

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />


<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CreditVaultHoldings </title>
    <link rel="icon" type="image/png" href="assets/images/logo/logo3.PNG">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/webfont/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/owlcarousel/assets/owl.theme.default.css">
    <link rel="stylesheet" href="assets/webfont/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/bsnav-master/dist/bsnav.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!-- header  -->
    <?php include 'header.php'; ?>
    <!-- header / END -->



    <!-- Inner Banner -->
    <section class="bg-dark bg-img position-relative inner-banner py-5" style="background-image: url(images/services-bg-01.jpg);">
        <div class="bg_overlay bg-dark"></div>
        <div class="container">
            <div class="inner-banner-wrap d-table w-100">
                <div class="inner-banner-content d-table-cell align-middle w-100 text-center text-white">
                    <div class="row">
                        <div class="col-12">
                            <h2 class="h1 mb-2">Services</h2>
                            <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                                <ol class="breadcrumb bg-transparent m-0 p-0">
                                    <li class="breadcrumb-item">
                                        <a href="./">Home</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">Services</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Inner Banner / END -->

    <!-- hiro_benner_Service -->
    <!-- hiro_benner_Service -->
    <div class="our_services py-100-70">
        <div class="container">
            <div class="section-title text-center mb-50">
                <h6 class="h5 font-weight-lighter">Our Services</h6>
                <h2 class="h1 mb-3">What We Do</h2>
                <div class="border-title"></div>
            </div>
            <div class="row">
                <!-- services_box -->
                <div class="col-md-6 col-sm-6 col-lg-4 col-xl-4 mb-30">
                    <div class="services_box position-relative">
                        <img src="images/service/01.jpg" alt="" class="mb-4 img-fluid">
                        <h5 class="font-weight-bold h4">Digital Banking</h5>
                        <p>With our digital banking services, we offer you the choice to access your account anytime, anywhere from your laptop or smartphone.</p>
                    </div>
                </div>
                <!--End oF services_box -->
                <!-- services_box -->
                <div class="col-md-6 col-sm-6 col-lg-4 col-xl-4 mb-30">
                    <div class="services_box position-relative">
                        <img src="images/service/02.jpg" alt="" class="mb-4 img-fluid">
                        <h5 class="font-weight-bold h4">Corporate Solutions</h5>
                        <p>We are committed to the development of the real sectors of the economy. We offer a portfolio of corporate & commercial banking services.</p>
                    </div>
                </div>
                <!--End oF services_box -->
                <!-- services_box -->
                <div class="col-md-6 col-sm-6 col-lg-4 col-xl-4 mb-30">
                    <div class="services_box position-relative">
                        <img src="images/service/04.jpg" alt="" class="mb-4 img-fluid">
                        <h5 class="font-weight-bold h4">Loans</h5>
                        <p>With longer-tenure credit, flexible payment plan and lower equity, banking with us is a rewarding relationship that enables you to enjoy life.</p>
                    </div>
                </div>
                <!--End oF services_box -->
                <!-- services_box -->
                <div class="col-md-6 col-sm-6 col-lg-4 col-xl-4 mb-30">
                    <div class="services_box position-relative">
                        <img src="images/service/03.jpg" alt="" class="mb-4 img-fluid">
                        <h5 class="font-weight-bold h4">Personal Banking </h5>
                        <p>We cater for your innermost needs by giving you an array of banking options that suit your personality.</p>
                    </div>
                </div>
                <!--End oF services_box -->

                <!-- services_box -->
                <div class="col-md-6 col-sm-6 col-lg-4 col-xl-4 mb-30">
                    <div class="services_box position-relative">
                        <img src="images/service/05.jpg" alt="" class="mb-4 img-fluid">
                        <h5 class="font-weight-bold h4">Money Transfers</h5>
                        <p>With these services, you can securely send and receive funds quickly and conveniently to anyone across the world. </p>
                    </div>
                </div>
                <!--End oF services_box -->
                <!-- services_box -->
                <div class="col-md-6 col-sm-6 col-lg-4 col-xl-4 mb-30">
                    <div class="services_box position-relative">
                        <img src="images/service/06.jpg" alt="" class="mb-4 img-fluid">
                        <h5 class="font-weight-bold h4">Strategic Advisory & Research</h5>
                        <p>Through the maintenance of a quality balance sheet, we will support infrastructural development across the continent and be the lead bank in Africa’s renaissance</p>
                    </div>
                </div>
                <!--End oF services_box -->
            </div>
        </div>
    </div>
    <!-- End of hiro_benner_Service -->

    <?php include 'footer.php'; ?>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="js/jquery-3.3.1.slim.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/owlcarousel/owl.carousel.min.js"></script>
    <script src="assets/bsnav-master/dist/bsnav.min.js"></script>
    <script src="js/theme.js"></script>
</body>


<!-- services.php  07:33:18 GMT -->

</html>