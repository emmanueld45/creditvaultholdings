<?php
session_start();

include 'classes/database.class.php';
include 'classes/admin.class.php';
include 'classes/users.class.php';
include 'classes/emails.class.php';

if (!isset($_SESSION['recaptcher'])) {
    $_SESSION['recaptcher'] = RAND(10000, 99999);
}


if (isset($_POST['submit'])) {
    if ($_POST['recaptcher'] == $_SESSION['recaptcher']) {
        $message = "Name: " . $_POST['name'] . ",<br> Email: " . $_POST['email'] . ",<br> Message: " . $_POST['message'] . "";
        $email_class->sendInfo($admin->getDetail($admin->admin_id, "email"), "New Message from contact form: " . $_POST['subject'], $message);
        echo '<script>
        window.location.href="contact-us?message_sent";
        </script>';
    } else {
        echo '<script>
        window.location.href="contact-us?invalid_code";
        </script>';
    }
}

?>
<!doctype html>





<html lang="en">

<!-- contact-us.php  07:33:19 GMT -->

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





    <section class="bg-dark bg-img position-relative inner-banner py-5" style="background-image: url(images/contact-us.jpg);">
        <div class="bg_overlay bg-dark d-none"></div>
        <div class="container">
            <div class="inner-banner-wrap d-table w-100">
                <div class="inner-banner-content d-table-cell align-middle w-100 text-center text-white">

                </div>
            </div>
        </div>
    </section>

    <div class="contact_us py-100-70">
        <div class="container">
            <div class="section-title text-center mb-50">
                <h2 class="h1 mb-3">Contact Us</h2>
                <h6 class="h5 font-weight-lighter">At CreditVaultHoldings we never stop looking for ways to make banking simpler, smarter and better. And as our customer, you should always expect to see new developments from us. Try chatting with us through our livechat or send us a message
                    using our contact form. It’s that easy.</h6>
                <div class="border-title"></div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-9 col-xl-8 col-12 mb-30">
                    <form class="contact_form" action="" method="POST">
                        <?php
                        if (isset($_GET['invalid_code'])) {
                            echo "<div class='alert alert-danger' style='text-align:center;'>Invalid code!</div>";
                        }

                        if (isset($_GET['message_sent'])) {
                            echo "<div class='alert alert-success' style='text-align:center;'>Message sent successfully!</div>";
                        }
                        ?>

                        <div class="row">
                            <div class="col-md-12 form-group">
                                <input type="text" name="name" class="form-control" placeholder="Enter  Name" required="">
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="email" name="email" class="form-control" placeholder="Enter Email " required="">
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="text" name="subject" class="form-control" placeholder="Enter Subject" required="">
                            </div>
                            <div class="col-md-12 form-group">
                                <textarea class="form-control" name="message" placeholder="Your Message" required=""></textarea>
                            </div>

                            <div class="col-md-12 form-group">
                                <div style="padding:10px;border:1px solid lightgrey;margin-bottom:10px;border-radius:5px;">
                                    <h4 style="color:royalblue;font-weight;bold">Code: <?php echo $_SESSION['recaptcher']; ?></h4>
                                    <input type="number" placeholder="Enter Code" name="recaptcher" id="recaptcher" class="form-control" style="color:black;" required>
                                </div>
                            </div>


                            <hr>

                            <div class="col-md-12 text-center">
                                <button type="submit" name="submit" class="btn btn-form rounded-pill py-2 px-5">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>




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


<!-- contact-us.php  07:33:20 GMT -->

</html>