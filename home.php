<?php
session_start();

include 'classes/database.class.php';
include 'classes/admin.class.php';
include 'classes/users.class.php';


?>
<!doctype html>





<html lang="en">

<!--   07:32:49 GMT -->

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />


<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>CreditVaultHoldings </title>
    <!-- <link rel="icon" type="image/png" href="assets/images/logo/logo.svg"> -->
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







    <!-- hiro_benner_slider -->
    <div class="hiro_benner_slider h-100 position-relative">
        <div class="item h-100 bg-img" style="background-image: url(images/hiro/img_01.jpg);">
            <div class="d-table h-100vh mx-h-1080 w-100">
                <div class="d-table-cell align-middle w-100">
                    <!-- <div class="bg_overlay"></div> -->
                    <div class="container py-5 position-relative">
                        <div class="hiro_contant">
                            <h6 class="h2 font-weight-lighter text-white">We Are Experience</h6>
                            <p class="text-white mb-4">Our Internet Banking Service gives you unrestricted<br> and secure access to your account</p>
                            <div class="btn-hiro">
                                <a href="login" class="btn btn-primary rounded-pill px-4 px-md-5 mr-2 mr-md-4">Login</a><a href="signup" class="btn rounded-pill btn-outline-white px-4 px-md-5">Register</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End of hiro_benner_slider -->
    <!-- Our Team -->
    <div class="hiro_benner_service position-relative mt-5 mt-md-n5">
        <div class="container">
            <div class="row no-gutters">
                <!-- Service -->
                <div class="col-lg-4 col-md-4 col-12 mb-md-0 mb-3">
                    <div class="card-service" style="background-image: url(images/Financial-bg.jpg);">
                        <div class="card-service-con px-4  py-4">
                            <img src="images/Financial.png" alt="" class="img-fluid">
                            <h6 class="text-white"><small>Quality Services</small></h6>
                            <h3 class="text-white font-weight-bold">Business Solution </h3>
                            <p class="text-white mb-0">Whether you run your business from home or on the move, internet Banking is the right support for you.</p>
                        </div>
                        <img src="images/Financial.png" alt="" class="img-fluid bottom-img">
                    </div>
                </div>
                <!--End Service -->
                <!-- Service -->
                <div class="col-lg-4 col-md-4 col-12  mb-md-0 mb-3">
                    <div class="card-service" style="background-image: url(images/Inventory-bg.jpg);">
                        <div class="card-service-con px-4  py-4">
                            <img src="images/Inventory.png" alt="" class="img-fluid">
                            <h6 class="text-white"><small>Secured Service</small></h6>
                            <h3 class="text-white font-weight-bold">Financial</h3>
                            <p class="text-white mb-0">As you financial services partner, we remain committed to always providing you with exceptional service.</p>
                        </div>
                        <img src="images/Inventory.png" alt="" class="img-fluid bottom-img">
                    </div>
                </div>
                <!--End Service -->
                <!-- Service -->
                <div class="col-lg-4 col-md-4 col-12  mb-md-0 mb-3">
                    <div class="card-service" style="background-image: url(images/Individuals-bg.jpg);">
                        <div class="card-service-con px-4  py-4">
                            <img src="images/Individuals.png" alt="" class="img-fluid">
                            <h6 class="text-white"><small>Budget Friendly</small></h6>
                            <h3 class="text-white font-weight-bold">Individuals</h3>
                            <p class="text-white mb-0">Experience the freedom of banking on your own terms with the CreditVaultHoldings Online banking</p>
                        </div>
                        <img src="images/Individuals.png" alt="" class="img-fluid bottom-img">
                    </div>
                </div>
                <!--End Service -->
            </div>
        </div>
    </div>
    <!-- End of hiro_benner_Service -->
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
                        <p>Through the maintenance of a quality balance sheet, we will support infrastructural development across the continent and be the lead bank Malaysia’s renaissance</p>
                    </div>
                </div>
                <!--End oF services_box -->
            </div>
        </div>
    </div>
    <!-- End of hiro_benner_Service -->
    <!-- block_section -->
    <section class="block_section bg-light-dark">
        <div class="container-fluid p-0">
            <div class="row align-items-center no-gutters">
                <div class="col-md-12 mb-md-5 mb-lg-0 col-lg-6 ">
                    <div class="block_img">
                        <img src="images/img_01.jpg" alt="" class="img-fluid w-100">
                    </div>
                </div>
                <div class="col-md-12 my-4 my-lg-0 col-lg-6 pl-3 pr-3 pl-lg-5 pr-lg-0">
                    <div class="block_con">
                        <h3 class="font-weight-bold h2 mb-4"><span class="text-primary" style="color:#304ACA;"> Pioneering </span> innovation in the banking sector</h3>
                        <p class="mb-4 text-light f-asap">With multiple awards over the years, CreditVaultHoldings continues to distinguish itself in the financial service industry across the world. We are at the forefront of innovation on the continent as we aim to deliver excellent
                            services to our customers.</p>

                        <a href="about-us" class="btn btn-primary rounded-pill py-2 px-5">About Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- block_section -->
    <!-- block_section -->
    <section class="block_section py-100-70 pb-0">
        <div class="container ">
            <div class="slider_block">
                <div class="item">
                    <div class="row align-items-center bg-light-dark no-gutters">
                        <div class="col-md-12  col-lg-6 mb-lg-0 mb-30">
                            <div class="block_img">
                                <img src="images/video_img.jpg" alt="" class="img-fluid w-100">
                            </div>
                        </div>
                        <div class="col-md-12  col-lg-6 mb-lg-0 mb-30">
                            <div class="block_con pl-lg-5">
                                <h3 class="font-weight-bold h2 mb-4">Organisational Values <br> -Careers
                                </h3>
                                <p class="mb-4 text-light">We take our corporate culture very seriously and take proactive steps to enshrine it in the hearts of our employees. Our corporate culture is defined by our core values. We do not just train our people to be the best in
                                    the job, we also offer encouragement, recognition, and rewards. CreditVaultHoldings remains the ideal workplace to realise potential and enjoy career advancement.
                                </p>
                                <a href="about-us" class="btn btn-primary rounded-pill py-2 px-5">About Us</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- block_section -->
    <!-- Our Team -->
    <!--End Of Our Team -->
    <!--testimonial -->

    <!--End Of Our Team -->
    <!--Request a Free call back -->
    <div class="call-back bg-center py-100-70 position-relative" style="background-image: url(images/hiro/img_03.jpg);"></div>
    <!--End Request a Free call back -->
    <!--client  logo -->
    <!--End client Logo-->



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


<!--   07:33:08 GMT -->

</html>