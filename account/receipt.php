<?php
session_start();

include '../classes/database.class.php';
include '../classes/admin.class.php';
include '../classes/users.class.php';
include '../classes/emails.class.php';

if (!isset($_SESSION['user_id'])) {
    $admin->goTo("../login", "invalid_user");
}

$session_id = $_SESSION['user_id'];

if (isset($_POST['transfer'])) {

    $amount = mysqli_real_escape_string($db->conn, $_POST['amount']);
    $account_name = mysqli_real_escape_string($db->conn, $_POST['account_name']);
    $bank_name = mysqli_real_escape_string($db->conn, $_POST['bank_name']);
    $account_number = mysqli_real_escape_string($db->conn, $_POST['account_number']);
    $account_type = mysqli_real_escape_string($db->conn, $_POST['account_type']);
    $narration = mysqli_real_escape_string($db->conn, $_POST['narration']);

    if ($amount <= $user->getDetail($session_id, "balance")) {
        if ($user->getDetail($session_id, "freeze_domestic_transfers") == "Yes") {
            $admin->goTo("domestic-transfer", "verify_domestic_transfer");
            die();
        }
        $_SESSION['pin_verification_details'] = [$amount, $account_name, $bank_name, $account_number, $account_type, $narration];
        $_SESSION['pin_verification_type'] = "domestic_transfer";
        $otp = RAND(100000, 999999);
        $_SESSION['pin_verification_otp'] = $otp;
        // $email_class->sendOtpEmail($session_id, $otp, $amount);

        $admin->goTo("processing-transfer", "");
    } else {
        $admin->goTo("domestic-transfer", "insufficient_balance");
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type; encoding" content="text/html; charset=utf-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no"> -->
    <title>Domestic Transfer - CreditVaultHoldings </title>
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon.ico" />
    <link href="../assets/css/loader.css" rel="stylesheet" type="text/css" />
    <script src="../assets/js/loader.js"></script>
    <!--     BEGIN GLOBAL MANDATORY STYLES-->
    <link href="https://fonts.googleapis.com/css?family=Quicksand:400,500,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Raleway|Rock+Salt|Source+Code+Pro:300,400,600" rel="stylesheet">
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="../assets/css/plugins.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="../assets/css/forms/custom-clipboard.css">
    <!--     END GLOBAL MANDATORY STYLES-->

    <link rel="stylesheet" href="../plugins/font-icons/fontawesome/css/regular.css">
    <link rel="stylesheet" href="../plugins/font-icons/fontawesome/css/fontawesome.css">

    <!--     BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES-->
    <link href="../plugins/apex/apexcharts.css" rel="stylesheet" type="text/css">
    <link href="../assets/css/dashboard/dash_1.css" rel="stylesheet" type="text/css" />
    <link href="../assets/css/components/cards/card.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="../plugins/bootstrap-select/bootstrap-select.min.css">
    <!--    profile css-->
    <link rel="stylesheet" type="text/css" href="../plugins/dropify/dropify.min.css">
    <link href="../assets/css/users/account-setting.css" rel="stylesheet" type="text/css" />
    <link href="../assets/css/components/custom-modal.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="../assets/css/card/card.css">
    <link rel="stylesheet" href="../assets/css/card/displayCard.css">
    <!--    <link href="../assets/css/users/user-profile.css" rel="stylesheet" type="text/css" />-->

    <!--    end of table css-->


    <!-- toaster -->
    <link rel="stylesheet" type="text/css" href="../assets/css/elements/alert.css">
    <link href="../plugins/notification/snackbar/snackbar.min.css" rel="stylesheet" type="text/css" />
    <link href="../plugins/file-upload/file-upload-with-preview.min.css" rel="stylesheet" type="text/css" />
    <link href="../plugins/sweetalerts/sweetalert2.min.css" rel="stylesheet" type="text/css" />
    <link href="../plugins/sweetalerts/sweetalert.css" rel="stylesheet" type="text/css" />
    <link href="../assets/css/components/custom-sweetalert.css" rel="stylesheet" type="text/css" />
    <script src="../plugins/sweetalerts/promise-polyfill.js"></script>
    <script src="../assets/js/libs/jquery-3.1.1.min.js"></script>




    <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->

    <style>
        @media screen and (max-width: 600px) {
            .layout-visible {
                visibility: hidden;
                clear: both;
                float: left;
                margin: 10px auto 5px 20px;
                width: 28%;
                display: none;
            }

            .wrapper .watermark-container img {
                width: 200px;

            }
        }
    </style>


    <style>
        body {
            margin: 0;
            background-color: #F6F8F9;
        }

        table {
            border-spacing: 0;
        }

        td {
            padding: 0;
        }

        img {
            border: 0;
        }

        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #F6F8F9;
            padding-bottom: 60px;
            padding-top: 20px;
            position: relative;
        }

        .wrapper .watermark-container {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0px;
            left: 0px;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0.1;
        }

        .wrapper .watermark-container img {
            width: 30%;
            transform: rotate(-45deg);
        }

        .main {
            background-color: #ffffff;
            margin: 0 auto;
            width: 90%;
            max-width: 600px;
            border-spacing: 0;
            font-family: sans-serif;
            color: #171a1b
        }

        .two-columns {
            text-align: center;
            font-size: 0;
        }

        .two-columns .column {
            width: 100%;
            max-width: 300px;
            display: inline-block;
            vertical-align: top;
            text-align: center;
        }

        .two-columns .column .logo-text {
            font-size: 20px;
        }

        .footer .footer-link {
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            display: block;
            margin-bottom: 10px;
        }
    </style>


</head>

<body>



    <!--  BEGIN MAIN CONTAINER  -->
    <center class="wrapper">
        <div class="watermark-container">
            <img src="../assets/images/logo/logo3.PNG" alt="">
        </div>

        <table class="main" width="100%">
            <tr>
                <td height="8" style="background-color:#0A183D;"></td>
            </tr>

            <tr>
                <td style="padding:0px;">
                    <table width="100%">
                        <tr>
                            <td class="two-columns" style="background-color:#0A183D;display:flex;align-items:center;">
                                <table class="column">
                                    <tr>
                                        <td style="padding:0 80px 10px;text-align:center;">
                                            <a href="https://creditvaultholdings.com" style="color:#0A183D;">
                                                <img src="../assets/images/logo/logo3.PNG" style="width:120px;height:auto;border-radius:50%;" />
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                                <table class="column">
                                    <tr>
                                        <td style="padding:20px 72px;">
                                            <span class="logo-text"></span>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td height="8" style="background-color:#fff;"></td>
            </tr>
            <tr>
                <td class="content" style="padding:30px 20px;font-size:14px;">
                    <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;font-weight:bold;color:#0A183D;">Transaction Date:</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">21-March-2024 06:00 PM</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;font-weight:bold;color:#0A183D;">Transaction Reference:</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">2020477464267264724799</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;font-weight:bold;color:#0A183D;">Transaction Amount:</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">$60000</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;font-weight:bold;color:#0A183D;">Beneficiary Bank:</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">Wells Fargo</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;font-weight:bold;color:#0A183D;">Beneficiary Account:</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">1736264544</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;font-weight:bold;color:#0A183D;">Beneficiary Name:</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">John Doe</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;font-weight:bold;color:#0A183D;">Narration:</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">Payment fee</td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td class="footer" style="background-color:#0A183D;">
                    <table width="100%">
                        <tr>

                            <td style="width:100%;text-align:center;padding:50px 20px;">
                                <a href="https://creditvaultholdings.com" class="footer-link">www.creditvaultholdings.com</a>


                                <a class="footer-link" style="margin-top:30px;">Copyright <span>&copy;</span> CreditVaultHoldings. All rights reserved.</a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </center>
    <!-- END MAIN CONTAINER -->

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <!--<script src="../assets/js/libs/jquery-3.1.1.min.js"></script>-->
    <script src="../bootstrap/js/popper.min.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <script src="../plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../plugins/bootstrap-select/bootstrap-select.min.js"></script>
    <script src="../plugins/file-upload/file-upload-with-preview.min.js"></script>
    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/users/account-settings.js"></script>
    <script src="../plugins/dropify/dropify.min.js"></script>
    <script src="../plugins/blockui/jquery.blockUI.min.js"></script>

    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
    <script src="../assets/js/custom.js"></script>
    <script>
        var data = null;
        console.log(data);

        function crypto_type(id) {
            for (var i = 0; i < data.length; i++) {
                if (id == data[i].id) {
                    $("#wallet_address").val(data[i].wallet_address);
                }
            }
        }
        var firstUpload = new FileUploadWithPreview('myFirstImage')
    </script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->


    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="../plugins/table/datatable/datatables.js"></script>
    <script>
        $('#default-ordering').DataTable({
            "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
                "<'table-responsive'tr>" +
                "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
            "oLanguage": {
                "oPaginate": {
                    "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
                    "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
                },
                "sInfo": "Showing page _PAGE_ of _PAGES_",
                "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
                "sSearchPlaceholder": "Search...",
                "sLengthMenu": "Results :  _MENU_",
            },
            //"order": [[ 3, "desc" ]],
            "stripeClasses": [],
            "lengthMenu": [7, 10, 20, 50],
            "pageLength": 7,
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass(' pagination-style-13 pagination-bordered');
            }
        });
    </script>
    <!-- END PAGE LEVEL SCRIPTS -->


    <script>
        // Get the Toast button
        var toastButton = document.getElementById("toast-btn");
        // Get the Toast element
        var toastElement = document.getElementsByClassName("toast")[0];

        toastButton.onclick = function() {
            $('.toast').toast('show');
        }
    </script>



    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->

    <script src="../plugins/apex/apexcharts.min.js"></script>
    <script src="../assets/js/custom.js"></script>
    <script src="../assets/js/dashboard/dash_1.js"></script>
    <script src="../plugins/sweetalerts/sweetalert2.min.js"></script>
    <script src="../plugins/sweetalerts/custom-sweetalert.js"></script>
    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->

    <script src="../plugins/notification/snackbar/snackbar.min.js"></script>
    <script src="../assets/js/clipboard/clipboard.min.js"></script>
    <script src="../assets/js/forms/custom-clipboard.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/imask/3.4.0/imask.min.js"></script>
    <script src="../assets/js/card/card.js"></script>
    <!-- END PAGE LEVEL PLUGINS -->

    <!--  BEGIN CUSTOM SCRIPTS FILE  -->
    <script src="../assets/js/components/notification/custom-snackbar.js"></script>


    <script>
        // window.print();
    </script>



</body>

</html>