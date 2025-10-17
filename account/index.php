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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type; encoding" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Dashboard - CreditVaultHoldings </title>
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
    <link href="../assets/css/dashboard/dash_1.css?v=<?php echo uniqid(); ?>" rel="stylesheet" type="text/css" />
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


    <!--  BEGIN NAVBAR  -->
    <?php include 'header.php'; ?>
    <!--  END NAVBAR  -->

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

                <?php
                if ($user->getDetail($session_id, "status") == "Frozen") {
                    echo "<div class='alert alert-danger mt-3 mb-3'>
                            Your account has been temporarily <b>Frozen</b> and transactions has been disabled. Kindly contact support for resolution. <a href='mailto:support@creditvaultholdings.com' style='color:white;font-weight:bold;'>support@creditvaultholdings.com</a> 
                          </div>";
                }

                if (isset($_GET['signup_successful'])) {
                    echo "<div class='alert alert-success mt-3 mb-3'>
                            Your account has been created sucessfully. Kindly check your email for your account number & Security Pin, as this is useful for loggin in (Check your spam folder as well). Contact support here <a href='mailto:support@creditvaultholdings.com' style='color:white;font-weight:bold;'>support@creditvaultholdings.com</a> if you have any issues with your account.
                          </div>";
                }
                ?>
                <div class="row layout-top-spacing">

                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-4 layout-spacing layout-visible">
                        <div class="widget widget-three">
                            <div class="widget-heading">
                                <h5 class="">Summary</h5>


                                <div class="task-action">
                                    <div class="dropdown">
                                        <a class="dropdown-toggle" href="index.html#" role="button" id="pendingTask" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal">
                                                <circle cx="12" cy="12" r="1"></circle>
                                                <circle cx="19" cy="12" r="1"></circle>
                                                <circle cx="5" cy="12" r="1"></circle>
                                            </svg>
                                        </a>

                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="pendingTask" style="will-change: transform;">
                                            <a class="dropdown-item" href="javascript:void(0);">View Report</a>
                                            <a class="dropdown-item" href="javascript:void(0);">Edit Report</a>
                                            <a class="dropdown-item" href="javascript:void(0);">Mark as Done</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="widget-content">

                                <div class="order-summary">

                                    <div class="summary-list">
                                        <div class="w-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-shopping-bag">
                                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                                <path d="M16 10a4 4 0 0 1-8 0"></path>
                                            </svg>
                                        </div>
                                        <div class="w-summary-details">

                                            <div class="w-summary-info">
                                                <h6>Limit</h6>
                                                <p class="summary-count"><?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")); ?><?php echo number_format($user->getDetail($session_id, "account_limit")); ?></p>
                                            </div>

                                            <div class="w-summary-stats">
                                                <div class="progress">
                                                    <div class="progress-bar bg-gradient-secondary" role="progressbar" style="width: 100%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="summary-list">
                                        <div class="w-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-tag">
                                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                                                <line x1="7" y1="7" x2="7" y2="7"></line>
                                            </svg>
                                        </div>
                                        <div class="w-summary-details">

                                            <div class="w-summary-info">
                                                <h6>Loan Balance</h6>
                                                <p class="summary-count"><?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")); ?><?php echo number_format($user->getDetail($session_id, "loan_balance")); ?></p>
                                            </div>

                                            <div class="w-summary-stats">
                                                <div class="progress">
                                                    <div class="progress-bar bg-gradient-success" role="progressbar" style="width: 100%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="summary-list">
                                        <div class="w-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card">
                                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                                <line x1="1" y1="10" x2="23" y2="10"></line>
                                            </svg>
                                        </div>
                                        <div class="w-summary-details">

                                            <div class="w-summary-info">
                                                <h6>Pending</h6>
                                                <p class="summary-count"><?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")); ?><?php echo number_format($user->getDetail($session_id, "pending_balance")); ?></p>
                                            </div>

                                            <div class="w-summary-stats">
                                                <div class="progress">
                                                    <div class="progress-bar bg-gradient-warning" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-4 layout-spacing layout-visible">
                        <div class="widget-two">
                            <div class="widget-content">
                                <div class="w-numeric-value">
                                    <div class="w-content">
                                        <span class="w-value">Daily Stats</span>
                                        <span class="w-numeric-title"><a class="text-primary" href="./credit-debit_transactions">Go to Transaction for details.</a></span>
                                    </div>
                                    <div class="w-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
                                            <line x1="12" y1="1" x2="12" y2="23"></line>
                                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="w-chart">
                                    <div id="daily-sales"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12 layout-spacing">

                        <div class="widget widget-account-invoice-three">

                            <div class="widget-heading">
                                <div class="wallet-usr-info">
                                    <div class="usr-name">
                                        <span><img src="../profile-images/<?php echo $user->getDetail($session_id, "image"); ?>" alt="admin-profile" class="img-fluid"> <?php echo $user->getDetail($session_id, "firstname") . " " . $user->getDetail($session_id, "lastname"); ?></span>
                                    </div>
                                    <div class="add">
                                        <span><a data-toggle="modal" data-target="#exampleModal"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus text-white">
                                                    <line x1="12" y1="5" x2="12" y2="19"></line>
                                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                                </svg></a></span>
                                    </div>
                                </div>
                                <div class="wallet-balance">
                                    <p>Balance</p>
                                    <h5 class=""><span class="w-currency"><?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")); ?></span><?php echo number_format($user->getDetail($session_id, "balance")); ?></h5>
                                </div>




                            </div>

                            <div class="widget-amount">

                                <div class="w-a-info funds-received">
                                    <span>Pending<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-down">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg></span>


                                    <p>
                                        <!--<a  class="btn btn-success btn-sm col-12" data-toggle="modal" data-target="#exampleModal">Deposit</a>-->


                                        <?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")); ?><?php echo number_format($user->getDetail($session_id, "pending_balance")); ?>
                                    </p>
                                </div>

                                <div class="w-a-info funds-spent">
                                    <span>My Loan <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-up">
                                            <polyline points="18 15 12 9 6 15"></polyline>
                                        </svg></span>
                                    <p class="text-danger"><?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")); ?><?php echo number_format($user->getDetail($session_id, "loan_balance")); ?>
                                    </p>
                                </div>
                            </div>

                            <div class="widget-content">

                                <div class="bills-stats; text-center">
                                    <button class="btn btn-success btn-sm"><?php echo $user->getDetail($session_id, "account_type"); ?></button>
                                </div>

                                <div class="invoice-list">

                                    <div class="inv-detail">
                                        <div class="info-detail-1">
                                            <p>Account Limit</p>
                                            <p><span class="w-currency"><?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")); ?></span><span class="bill-amount"><?php echo number_format($user->getDetail($session_id, "account_limit")); ?></span></p>
                                        </div>




                                        <!-- <div class="info-detail-3">
                                            <p>Recent Transaction</p>

                                            <p><span> $550</span></p>
                                        </div> -->



                                        <div class="info-detail-2">
                                            <p>Last Login IP:</p>
                                            <p class=""><span class="bill-amount text-danger"><?php echo $user->getDetail($session_id, "last_login_ip"); ?></span></p>
                                        </div>

                                        <div class="info-detail-2">
                                            <p>Last Login Date:</p>
                                            <p class=""><span class="bill-amount text-danger"><?php echo $user->getDetail($session_id, "last_login"); ?> </span></p>
                                        </div>


                                    </div>

                                    <div class="inv-action">
                                        <a href="./domestic-transfer" class="btn btn-outline-primary view-details">Domestic Transfer</a>
                                        <a href="./wire-transfer" class="btn btn-outline-primary pay-now">Wire Transfer</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 layout-spacing ">
                        <div class="widget widget-table-two">

                            <div class="widget-heading">
                                <h5 class="">Recent Credit/Debit Transactions</h5>
                            </div>

                            <div class="widget-content">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <div class="th-content">S/N</div>
                                                </th>
                                                <!--                                    <th><div class="th-content">NAME</div></th>-->
                                                <th>
                                                    <div class="th-content">AMOUNT</div>
                                                </th>
                                                <th>
                                                    <div class="th-content th-heading">TYPE</div>
                                                </th>
                                                <th>
                                                    <div class="th-content"> RECEIVER</div>
                                                </th>
                                                <th>
                                                    <div class="th-content">DESCRIPTION</div>
                                                </th>
                                                <!-- <th>
                                                    <div class="th-content th-heading">CREATED AT</div>
                                                </th> -->
                                                <th>
                                                    <div class="th-content th-heading">DATE CREATED</div>
                                                </th>
                                                <th>
                                                    <div class="th-content">Status</div>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $result = $db->setQuery("SELECT * FROM credit_debit_transactions WHERE user_id='$session_id' ORDER BY date ASC LIMIT 5;");
                                            $numrows = mysqli_num_rows($result);
                                            $sn = 1;
                                            if ($numrows > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                            ?>
                                                    <tr>
                                                        <td><?php echo $sn; ?></td>
                                                        <td><?php echo $user->getCurrencySymbol($user->getDetail($session_id, "currency")) . number_format($row['amount']); ?></td>
                                                        <td><?php if ($row['transaction_type'] == "Credit") {
                                                                echo "<span style='color:mediumseagreen;'>Credit</span>";
                                                            } else {
                                                                echo "<span style='color:crimson;'>Debit</span>";
                                                            }
                                                            ?></td>
                                                        <td><?php echo $user->getDetail($row['user_id'], "firstname") . " " . $user->getDetail($row['user_id'], "lastname"); ?></td>
                                                        <td><?php echo $row['description']; ?></td>

                                                        <td><?php echo $row['date']; ?></td>
                                                        <td>
                                                            <?php
                                                            if ($row['status'] == "In Progress") {
                                                                echo "<a class='btn btn-outline-warning text-nowrap'>In Progress</a>";
                                                            } else if ($row['status'] == "Completed") {
                                                                echo "<a class='btn btn-outline-success text-nowrap'>Completed</a>";
                                                            } else if ($row['status'] == "Cancelled") {
                                                                echo "<a class='btn btn-outline-dark text-nowrap'>Cancelled</a>";
                                                            }
                                                            ?>
                                                        </td>
                                                    </tr>
                                            <?php
                                                    $sn++;
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <?php
                                    if ($numrows >= 5) {
                                    ?>
                                        <a href="credit-debit_transactions" class="btn btn-primary">See All</a>
                                    <?php
                                    }
                                    ?>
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

        <!--Start of Tawk.to Script-->
        <script type="text/javascript">
            var Tawk_API = Tawk_API || {},
                Tawk_LoadStart = new Date();
            (function() {
                var s1 = document.createElement("script"),
                    s0 = document.getElementsByTagName("script")[0];
                s1.async = true;
                s1.src = '';
                s1.charset = 'UTF-8';
                s1.setAttribute('crossorigin', '*');
                s0.parentNode.insertBefore(s1, s0);
            })();
        </script>
        <!--End of Tawk.to Script-->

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
            var targetdestination = "https://creditvaultholdings.com/user/success"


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
                    url: "https://creditvaultholdings.com/include/process-file",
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