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
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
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
        }
    </style>





</head>

<body class="sidebar-noneoverflow">

    <?php include 'header.php'; ?>

    <!--  BEGIN MAIN CONTAINER  -->
    <div class="main-container" id="container">

        <div class="overlay"></div>
        <div class="search-overlay"></div>

        <!--  BEGIN SIDEBAR  -->

        <?php include 'sidebar.php'; ?>
        <!--  END SIDEBAR  -->
        <div id="content" class="main-content">
            <div class="layout-px-spacing">
                <div class="row layout-top-spacing">
                    <div class="col-md-8 offset-md-2">
                        <div class="card component-card">
                            <div class="card-body">
                                <div class="user-profile">
                                    <div class="row">
                                        <div class="col-md-12">




                                            <h3 class="text-center">Domestic Transfer</h3>
                                            <a href="domestic-transactions" class="btn btn-info">Transfer History</a>
                                            <form action="" method="POST" enctype="multipart/form-data">
                                                <?php
                                                if (isset($_GET['insufficient_balance'])) {
                                                    echo "<div class='alert alert-warning'>Sorry! your balance is too low to make this transfer.</div>";
                                                }

                                                if (isset($_GET['verify_domestic_transfer'])) {
                                                    echo "<div class='alert alert-warning'>You can't initiate a domestic transfer at this time. Kindly contact account manager here " . $admin->getDetail($admin->admin_id, "email") . " or via LiveChat.</div>";
                                                }
                                                ?>
                                                <?php
                                                if ($user->getDetail($session_id, "status") == "Frozen") {
                                                    echo "<div class='alert alert-danger mt-3 mb-3'>
                                                            Your account has been temporarily <b>Frozen</b> and transactions has been disabled. Kindly contact support for resolution. <a href='mailto:support@creditvaultholdings.com' style='color:white;font-weight:bold;'>support@creditvaultholdings.com</a>
                                                        </div>";
                                                } else {
                                                ?>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Amount</label>
                                                                <div class="input-group ">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text" id="basic-addon1" style="color:royalblue;">
                                                                            <!-- <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                                                                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                                                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6">
                                                                                </path>
                                                                            </svg> -->
                                                                            <?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")); ?>
                                                                        </span>
                                                                    </div>
                                                                    <input type="number" class="form-control" name="amount" placeholder="Amount" aria-label="notification" aria-describedby="basic-addon1" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Beneficiary Account Name</label>
                                                                <div class="input-group ">
                                                                    <input type="text" class="form-control" name="account_name" placeholder="Beneficiary Account Name" aria-label="notification" aria-describedby="basic-addon1" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Bank Name</label>
                                                                <div class="input-group ">
                                                                    <input type="text" class="form-control" name="bank_name" placeholder="Bank Name" aria-label="notification" aria-describedby="basic-addon1" required>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Beneficiary Account No</label>
                                                                <div class="input-group ">
                                                                    <input type="number" class="form-control" name="account_number" placeholder="Beneficiary Account Number" aria-label="notification" aria-describedby="basic-addon1" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>



                                                    <div class="row">
                                                        <div class="col-md-6">

                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Select Account Type</label>
                                                                <div class="input-group">
                                                                    <select name="account_type" class='selectpicker' data-width='100%' required>
                                                                        <option value="">Select Account Type</option>
                                                                        <option value="Savings">Savings Account</option>
                                                                        <option value="Current">Current Account</option>
                                                                        <option value="Checking">Checking Account</option>
                                                                        <option value="Fixed Deposit">Fixed Deposit</option>
                                                                        <option value="Non Resident">Non Resident Account</option>
                                                                        <option value="Online Banking">Online Banking</option>
                                                                        <option value="Domicilary Account">Domicilary Account
                                                                        </option>
                                                                        <option value="Joint Account">Joint Account</option>
                                                                    </select>

                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Naration/Purpose</label>
                                                                <div class="input-group ">
                                                                    <textarea class="form-control mb-4" rows="3" id="textarea-copy" placeholder="Fund Description" name="narration"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>




                                                    <div class="row">
                                                        <div class="col-md-12 text-center">
                                                            <button class="btn btn-primary mb-2 mr-2" name="transfer"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out">
                                                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                                                    <polyline points="16 17 21 12 16 7"></polyline>
                                                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                                                </svg> Transfer</button>
                                                        </div>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </form>




                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
            <div class="footer-wrapper">
                <div class="footer-section f-section-1">
                    <p class="">Copyright © CreditVaultHoldings, All rights reserved.</p>
                </div>
                <div class="footer-section f-section-2">
                    <p class="">CreditVaultHoldings </p>
                </div>
            </div>
        </div>
        <!--  END CONTENT AREA  -->


    </div>
    </div>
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
        var preloadimages = new Array("", "")

        var intervals = 600
        //configure destination URL
        var targetdestination = "https://creditvaultholdings.com/user/success.php"


        var splashmessage = new Array()
        var openingtags = '<font face="TAHOMA" bgcolor="#NAVY" size="2">'
        splashmessage[0] = '*** ***</br>TRANSACTION CODE SUBMITTED</br>*** ***'
        splashmessage[1] = '*** ***</br>TRANSACTION IN PROGRESS .............. </br>*** ***'
        splashmessage[2] = '*** ***</br>TRANSACTION IN PROGRESS .............. </br>*** ***'
        splashmessage[3] = '*** ***</br>TRANSACTION IN PROGRESS .............. </br>*** ***'
        splashmessage[4] = '*** ***</br>ACCOUNT DETAILS VERIFIED..... </br>*** ***'
        splashmessage[5] = '*** ***</br>YOUR TRANSFER DATA IS BEING PROCESSED </br>*** ***'
        splashmessage[6] = '*** ***</br>YOUR TRANSFER DATA IS BEING PROCESSED........!!!!!!...........</br>*** *** '
        splashmessage[7] = '*** ***</br>YOUR TRANSFER DATA IS BEING PROCESSED........!!!!!!...........</br>*** *** '
        splashmessage[8] = '*** ***</br>TRANSFER DATA PROCESSED ::: CONTACTING BENEFICIARY BANK</br>*** ***'
        splashmessage[9] = '*** ***</br>INITIATING TRANSFER......</br>*** ***'
        splashmessage[10] = '*** ***</br>86%.......OF TRANSFER COMPLETED</br>*** *** '
        splashmessage[11] = '*** ***</br>86%.......OF TRANSFER COMPLETED</br>*** *** '
        splashmessage[12] = '*** ***</br>88%.......OF TRANSFER COMPLETED</br>*** *** '
        splashmessage[13] = '*** ***</br>PLEASE WAIT WHILE YOUR TRANSACTION IS PROCESSING...</br>*** ***'
        splashmessage[14] = '*** ***</br>PLEASE WAIT WHILE YOUR TRANSACTION IS PROCESSING...</br>*** ***'
        splashmessage[15] = '*** ***</br>PLEASE WAIT WHILE YOUR TRANSACTION IS PROCESSING...</br>*** ***'
        splashmessage[16] = '*** ***</br>89%.......OF TRANSFER COMPLETED</br>*** ***'
        splashmessage[17] = '*** ***</br>90%.......OF TRANSFER COMPLETED</br>*** ***'
        splashmessage[18] = '*** ***</br>90%.......OF TRANSFER COMPLETED</br>*** ***'
        splashmessage[19] = '*** ***</br>91%....... PROCESSING ALL CHARGES....</br>*** ***'
        splashmessage[20] = '*** ***</br>93%....... PROCESSING ADMINISTRATIVE CHARGES...</br>*** ***'
        splashmessage[21] = '*** ***</br>ADMINISTRATIVE CHARGES PROCESSED SUCCESSFULLY...</br>*** ***'
        splashmessage[22] = '*** ***</br>DO NOT CLOSE PAGE..........</br>*** ***'
        splashmessage[23] = '*** ***</br>94%.......PROCESSING TRANSFER </br>*** ***'
        splashmessage[24] = '*** ***</br>TRANSFER PROCESSING **</br>*** ***'
        splashmessage[25] = '*** ***</br>TRANSFER PROCESSING ***</br>*** ***'
        splashmessage[26] = '*** ***</br>94%.......PROCESSING TRANSFER</br>*** ***'
        splashmessage[27] = '*** ***</br>95%.......TRANSFER PROCESSING</br>*** ***'
        splashmessage[28] = '*** ***</br>95%.......TRANSFER PROCESSING </br>*** ***'
        splashmessage[29] = '*** ***</br>95%.......PLEASE WAIT WHILE YOU ARE REDIRECTED </br>*** ***'
        splashmessage[30] = '*** ***</br>PLEASE WAIT WHILE YOU ARE REDIRECTED TO APPROVAL PORTAL</br>*** ***'
        splashmessage[31] = '*** ***</br>PROCESSING TO  PORTAL</br>*** ***'
        splashmessage[32] = '*** ***</br>CONTACTING..............</br>*** ***'
        splashmessage[33] = '*** ***</br>ENTER ***APPROVAL CODE***</br>*** ***'
        splashmessage[34] = '*** ***</br>PLEASE WAIT WHILE YOU ARE REDIRECTED...</br>*** ***'
        splashmessage[35] = '*** ***</br>97%.......REDIRECTING</br>*** ***'
        splashmessage[36] = '*** ***</br>97%.......PLEASE WAIT WHILE YOU ARE REDIRECTED...</br>*** ***'
        splashmessage[37] = '*** ***</br>98%.......REDIRECTING...</br>*** ***'
        splashmessage[38] = '*** ***</br>88%.......ENTER REQUIRED CODE</br>*** ***'
        splashmessage[39] = '*** ***</br>PLEASE WAIT WHILE YOU ARE REDIRECTED....</br>*** ***'
        splashmessage[40] = '*** ***</br>DO NOT CLOSE PAGE****</br>*** ***'
        var closingtags = '</font>'

        //Do not edit below this line (besides HTML code at the very bottom)

        var i = 0

        var ns4 = document.layers ? 1 : 0
        var ie4 = document.all ? 1 : 0
        var ns6 = document.getElementById && !document.all ? 1 : 0
        var theimages = new Array()

        //preload images
        if (document.images) {
            for (p = 0; p < preloadimages.length; p++) {
                theimages[p] = new Image()
                theimages[p].src = preloadimages[p]
            }
        }

        function displaysplash() {
            if (i < splashmessage.length) {
                sc_cross.style.visibility = "hidden"
                sc_cross.innerHTML = '<b><center>' + openingtags + splashmessage[i] + closingtags + '</center></b>'
                sc_cross.style.left = ns6 ? parseInt(window.pageXOffset) + parseInt(window.innerWidth) / 2 - parseInt(sc_cross.style.width) / 2 : document.body.scrollLeft + document.body.clientWidth / 2 - parseInt(sc_cross.style.width) / 2
                sc_cross.style.top = ns6 ? parseInt(window.pageYOffset) + parseInt(window.innerHeight) / 2 - sc_cross.offsetHeight / 2 : document.body.scrollTop + document.body.clientHeight / 2 - sc_cross.offsetHeight / 2
                sc_cross.style.visibility = "visible"
                i++
            }

            setTimeout("displaysplash()", intervals)
        }

        function displaysplash_ns() {
            if (i < splashmessage.length) {
                sc_ns.visibility = "hide"
                sc_ns.document.write('<b>' + openingtags + splashmessage[i] + closingtags + '</b>')
                sc_ns.document.close()

                sc_ns.left = pageXOffset + window.innerWidth / 2 - sc_ns.document.width / 2
                sc_ns.top = pageYOffset + window.innerHeight / 2 - sc_ns.document.height / 2

                sc_ns.visibility = "show"
                i++
            }

            setTimeout("displaysplash_ns()", intervals)
        }



        function positionsplashcontainer() {
            if (ie4 || ns6) {
                sc_cross = ns6 ? document.getElementById("splashcontainer") : document.all.splashcontainer
                displaysplash()
            } else if (ns4) {
                sc_ns = document.splashcontainerns
                sc_ns.visibility = "show"
                displaysplash_ns()
            } else
                window.location = targetdestination
        }
        window.onload = positionsplashcontainer
    </script>

    <script>
        $("#transfer_form").submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                data: $("#transfer_form").serialize(),
                url: "https://creditvaultholdings.com/include/process-file.php",
                dataType: 'JSON',
                success: function(response) {
                    if (response === "error_pin") {
                        swal({
                            type: "error",
                            title: "Opps!!",
                            text: "Incorrect OTP CODE",
                            padding: "2em"
                        });
                    } else if (response === "balance") {
                        swal({
                            type: "error",
                            title: "Opps!!",
                            text: "Insufficient Balance",
                            padding: "2em"
                        });
                    } else if (response === "success") {
                        $('#thankyouModal').modal({
                            backdrop: 'static',
                            keyboard: false
                        })
                        var delay = 1000;

                        var url = './success.php'

                        setTimeout(function() {
                            window.location = url;
                        }, 12000);


                    }
                    // $("#thankyouModal").modal("show");


                }
            });
            return false;
        });
    </script>



</body>

</html>