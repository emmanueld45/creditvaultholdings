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

if (isset($_POST['upload_picture'])) {
    $id = uniqid();
    $filename = $_FILES["image"]["name"];
    if ($filename != "") {
        $tempname = $_FILES["image"]["tmp_name"];
        $folder = "../profile-images/" . $id . $filename;
        $image = $id . $filename;
        move_uploaded_file($tempname, $folder);
    } else {
        $image = $user->getDetail($session_id, "image");
    }

    $user->setDetail($session_id, "image", $image);
    $admin->goTo("edit-profile", "image_changed");
}

if (isset($_POST['change_password'])) {
    $old_password = mysqli_real_escape_string($db->conn, $_POST['old_password']);
    $new_password = mysqli_real_escape_string($db->conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($db->conn, $_POST['confirm_password']);

    if ($old_password == $user->getDetail($session_id, "password")) {
        if ($new_password == $confirm_password) {
            $user->setDetail($session_id, "password", $new_password);
            $admin->goTo("edit-profile", "password_changed");
        } else {
            $admin->goTo("edit-profile", "incorrect_confirm_password");
        }
    } else {
        $admin->goTo("edit-profile", "incorrect_old_password");
    }
}


if (isset($_POST['change_pin'])) {
    $current_pin = mysqli_real_escape_string($db->conn, $_POST['current_pin']);
    $new_pin = mysqli_real_escape_string($db->conn, $_POST['new_pin']);
    $confirm_pin = mysqli_real_escape_string($db->conn, $_POST['confirm_pin']);

    if ($current_pin == $user->getDetail($session_id, "pin")) {
        if ($new_pin == $confirm_pin) {
            $user->setDetail($session_id, "pin", $new_pin);
            $admin->goTo("edit-profile", "pin_changed");
        } else {
            $admin->goTo("edit-profile", "incorrect_confirm_pin");
        }
    } else {
        $admin->goTo("edit-profile", "incorrect_current_pin");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type; encoding" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Edit Account - CreditVaultHoldings </title>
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
        <!--  BEGIN CONTENT AREA  -->
        <div id="content" class="main-content">
            <div class="layout-px-spacing">

                <div class="account-settings-container layout-top-spacing">

                    <div class="account-content">
                        <div class="scrollspy-example" data-spy="scroll" data-target="#account-settings-scroll" data-offset="-100">
                            <?php
                            if (isset($_GET['image_changed'])) {
                                echo "<div class='alert alert-success'>Picture uploaded successfully!</div>";
                            }
                            ?>
                            <?php
                            if (isset($_GET['incorrect_old_password'])) {
                                echo "<div class='alert alert-warning'>Old password is incorrect</div>";
                            }
                            if (isset($_GET['incorrect_confirm_password'])) {
                                echo "<div class='alert alert-warning'>Confirm password is incorrect</div>";
                            }
                            if (isset($_GET['password_changed'])) {
                                echo "<div class='alert alert-success'>Password changed successfully!</div>";
                            }
                            ?>
                            <?php
                            if (isset($_GET['incorrect_current_pin'])) {
                                echo "<div class='alert alert-warning'>Current Pin is incorrect</div>";
                            }
                            if (isset($_GET['incorrect_confirm_pin'])) {
                                echo "<div class='alert alert-warning'>Confirm Pin is incorrect</div>";
                            }
                            if (isset($_GET['pin_changed'])) {
                                echo "<div class='alert alert-success'>Pin changed successfully!</div>";
                            }
                            ?>
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                                    <form action="" id="general-info" class="section general-info" enctype="multipart/form-data" method="POST">

                                        <div class="info">
                                            <h6 class="">General Information</h6>
                                            <div class="row">
                                                <div class="col-lg-11 mx-auto">
                                                    <div class="row">
                                                        <div class="col-xl-2 col-lg-12 col-md-4 text-center">
                                                            <div class="upload mt-4 pr-md-4">
                                                                <center>
                                                                    <input type="file" id="input-file-max-fs" class="dropify" data-default-file="../profile-images/<?php echo $user->getDetail($session_id, "image"); ?>" name="image" data-max-file-size="2M" />
                                                                </center>
                                                                <p class="mt-2"><i class="flaticon-cloud-upload mr-1"></i> Upload Picture</p>
                                                                <div class="form-group text-center">
                                                                    <button class="btn btn-primary " name="upload_picture">Save</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-10 col-lg-12 col-md-8 mt-md-0 mt-4">
                                                            <div class="form">
                                                                <div class="row">
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label for="fullName">Account No</label>
                                                                            <input type="text" class="form-control mb-4" id="fullName" placeholder="Account Number" value="<?php echo $user->getDetail($session_id, "account_number"); ?>" readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label for="profession">Account Type</label>
                                                                            <input type="text" class="form-control mb-4" id="profession" placeholder="" value="<?php echo $user->getDetail($session_id, "account_type"); ?>" readonly>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label for="fullName">Email</label>
                                                                            <input type="text" class="form-control mb-4" id="fullName" placeholder="" value="<?php echo $user->getDetail($session_id, "email"); ?>" readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label for="profession">Date Of Birth</label>
                                                                            <input type="text" class="form-control mb-4" id="profession" placeholder="Date Of Birth" value="<?php echo $user->getDetail($session_id, "date_of_birth"); ?>" readonly>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label for="fullName">Occupation</label>
                                                                            <input type="text" class="form-control mb-4" placeholder="Ocuppation" value="<?php echo $user->getDetail($session_id, "occupation"); ?>" readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label for="profession">Phone Number</label>
                                                                            <input type="text" class="form-control mb-4" id="profession" placeholder="Phone" value="<?php echo $user->getDetail($session_id, "phone"); ?>" readonly>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- <div class="row">
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label for="fullName">Gender</label>
                                                                            <input type="text" class="form-control mb-4 text-capitalize" placeholder="Ocuppation" value="female" readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-sm-6">
                                                                        <div class="form-group">
                                                                            <label for="profession">Marital Status</label>
                                                                            <input type="text" class="form-control mb-4 text-capitalize" id="profession" placeholder="Date Of Birth" value="single" readonly>
                                                                        </div>
                                                                    </div>



                                                                </div> -->



                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                                <div class="col-xl-12 col-lg-12 col-md-12 layout-spacing">
                                    <form class="section about">
                                        <div class="info">
                                            <h5 class="">Contact Information</h5>
                                            <div class="row">
                                                <div class="col-md-11 mx-auto">
                                                    <div class="form-group">
                                                        <label>Contact Address</label>
                                                        <input type="text" class="form-control mb-4" name="acct_address" placeholder="Designer" value="<?php echo $user->getDetail($session_id, "city") . "," . $user->getDetail($session_id, "state") . " " . $user->getDetail($session_id, "country"); ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </form>
                                </div>

                                <div class="col-xl-6 col-lg-6 col-md-6 layout-spacing">
                                    <form action="" class="section about" method="POST">

                                        <div class="info">
                                            <h5 class="">Change Password</h5>
                                            <?php
                                            if (isset($_GET['incorrect_old_password'])) {
                                                echo "<div class='alert alert-warning'>Old password is incorrect</div>";
                                            }
                                            if (isset($_GET['incorrect_confirm_password'])) {
                                                echo "<div class='alert alert-warning'>Confirm password is incorrect</div>";
                                            }
                                            if (isset($_GET['password_changed'])) {
                                                echo "<div class='alert alert-success'>Password changed successfully!</div>";
                                            }
                                            ?>
                                            <div class="row">
                                                <div class="col-md-11 mx-auto">
                                                    <div class="form-group">
                                                        <label>Old Password</label>
                                                        <input type="password" class="form-control mb-4" name="old_password" placeholder="Old Password" value="">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>New Password</label>
                                                        <input type="password" class="form-control mb-4" name="new_password" placeholder="New Password" value="">
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Confirm Password</label>
                                                        <input type="password" class="form-control mb-4" name="confirm_password" placeholder="Confirm Password">
                                                    </div>

                                                    <div class="form-group">
                                                        <button class="btn btn-primary" name="change_password">Change Password</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 layout-spacing">
                                    <form action="" class="section about" method="POST" autocomplete="off" autofocus="off">
                                        <div class="info">
                                            <h5 class="">Change Pin</h5>
                                            <?php
                                            if (isset($_GET['incorrect_current_pin'])) {
                                                echo "<div class='alert alert-warning'>Current Pin is incorrect</div>";
                                            }
                                            if (isset($_GET['incorrect_confirm_pin'])) {
                                                echo "<div class='alert alert-warning'>Confirm Pin is incorrect</div>";
                                            }
                                            if (isset($_GET['pin_changed'])) {
                                                echo "<div class='alert alert-success'>Pin changed successfully!</div>";
                                            }
                                            ?>
                                            <div class="row">
                                                <div class="col-md-11 mx-auto">
                                                    <div class="form-group">
                                                        <label>Current Pin</label>
                                                        <input type="password" class="form-control mb-4" name="current_pin" placeholder="Current Pin" value="">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>New Pin</label>
                                                        <input type="password" class="form-control mb-4" name="new_pin" placeholder="New Pin" value="">
                                                    </div>

                                                    <div class="form-group">
                                                        <label>Confirm Pin</label>
                                                        <input type="password" class="form-control mb-4" name="confirm_pin" placeholder="Confirm Pin">
                                                    </div>
                                                    <div class="form-group">
                                                        <button class="btn btn-primary" name="change_pin">Change Pin</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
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