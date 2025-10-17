<?php
session_start();

include 'classes/database.class.php';
include 'classes/admin.class.php';
include 'classes/users.class.php';

$usdt_wallet = $admin->getDetail($admin->admin_id, "USDT_wallet");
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








    <!-- block_section -->
    <section class="block_section bg-light-dark">
        <div class="container-fluid p-0 py-5">
            <div class="row align-items-center no-gutters">
                <!-- <div style="width:100%;display:flex;justify-content:center;margin-top:10px;">
                    <img src="assets/images/logo/logo3.PNG" style="width:120px;border-radius:50%;" alt="">
                </div> -->

                <div class="col-md-12 my-4 my-lg-0 col-lg-12 pl-3 pr-3 pl-lg-5 pr-lg-0" style="width:100%;">
                    <div class="block_con" style="max-width:none;">
                        <h3 class="font-weight-bold h2 mb-4 text-center">Make<span class="text-primary" style="color:#005A9A !important;"> Payment </span></h3>
                        <p class="mb-4 text-light f-asap" style="text-align: center;">Send the payment of <span style="color:#005A9A;font-weight:600;">1,000 USDT (TRC-20)</span> to the wallet address below for account upgrade.</p>

                        <div style="width:100%;display:flex;justify-content:center;margin-top:10px;">
                            <div id="qrcode" style="width:150px;height:150px;background:#eee;"></div>
                        </div>
                        <div style="width:100%;display:flex;justify-content:center;margin-top:30px;">
                            <input type="text" class="form-control" style="border:1px solid lightgrey;max-width:400px;" value="<?php echo $usdt_wallet; ?>">
                        </div>
                        <div style="width:100%;display:flex;justify-content:center;margin-top:30px;">
                            <a onclick="done()" class="btn btn-primary rounded-pill py-2 px-5" style="color:#fff;">Done</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- block_section -->





    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="js/jquery-3.3.1.slim.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/owlcarousel/owl.carousel.min.js"></script>
    <script src="assets/bsnav-master/dist/bsnav.min.js"></script>
    <script src="js/theme.js"></script>
    <script src="assets/js/qrcode.min.js"></script>

    <script>
        document.getElementById("qrcode").innerHTML = "";
        var qrcode = new QRCode(document.getElementById("qrcode"), {
            text: "<?php echo $usdt_wallet; ?>",
            width: 150,
            height: 150,
            colorDark: "#12326b", //"#000000",
            colorLight: "#ffffff",
            padding: 1,
            correctLevel: QRCode.CorrectLevel.H
        });


        function done() {
            alert("Payment is currently being verified. You would be notified once payment has been received.")
        }
    </script>

    <link rel="stylesheet" href="assets/css/root.css?v=<?php echo uniqid(); ?>">
    <a href="https://t.me/creditvaultsupport" target="_blank">
        <img src="assets/images/telegram.webp" class="telegram-icon" alt="telegram" />
    </a>

    <a href="https://api.whatsapp.com/send?phone=<?php echo $admin->formatWhatsappPhone($admin->getDetail($admin->admin_id, "phone")); ?>&text=" target="_blank">
        <img src="assets/images/whatsapp1.png" class="whatsapp-icon" alt="whatsapp" />
    </a>
    <script src="assets/js/jquery.min.js"></script>
    <button class="google-translate-btn">Change Language</button>
    <div class="google-translate-container close">
        <button class="close-btn google-translate-close-btn">X</button>
        <div id="google_translate_element"></div>
    </div>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en'
            }, 'google_translate_element');
        }
    </script>

    <script>
        $(".google-translate-btn").click(function() {
            console.log("clicked")
            $(".google-translate-container").show()
        })

        $(".google-translate-close-btn").click(function() {
            $(".google-translate-container").hide()
        })
    </script>
</body>


<!--   07:33:08 GMT -->

</html>