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
    $country = mysqli_real_escape_string($db->conn, $_POST['country']);
    $swift_code = mysqli_real_escape_string($db->conn, $_POST['swift_code']);
    $routing_number = mysqli_real_escape_string($db->conn, $_POST['routing_number']);

    if ($amount <= $user->getDetail($session_id, "balance")) {
        if ($user->getDetail($session_id, "freeze_wire_transfers") == "Yes") {
            $admin->goTo("wire-transfer", "activate_account");
            die();
        }

        $_SESSION['pin_verification_details'] = [$amount, $account_name, $bank_name, $account_number, $account_type, $narration, $country, $swift_code, $routing_number];
        $_SESSION['pin_verification_type'] = "wire_transfer";
        $otp = RAND(100000, 999999);
        $_SESSION['pin_verification_otp'] = $otp;
        // $email_class->sendOtpEmail($session_id, $otp, $amount);

        $admin->goTo("processing-transfer", "");
    } else {
        $admin->goTo("wire-transfer", "insufficient_balance");
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type; encoding" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Wire Transfer - CreditVaultHoldings </title>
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
        .loader-container {
            position: fixed;
            top: 0px;
            left: 0px;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 5000;
            display: flex;
            justify-content: center;
            align-items: center;
        }


        .loader-container .box {
            /* width: 100px; */
        }

        .loader-container .box .image-container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .loader-container .box .image-container .image {
            width: 80px;
            height: 80px;
        }

        .loader-container .box .percentage {
            width: 100%;
            color: white;
            font-size: 14px;
            text-align: center;
        }

        .loader-container .box .content {
            width: 100%;
            color: white;
            font-size: 14px;
            text-align: center;
        }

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
<!-- <div class="loader-container">
    <div class="box">
        <div class="image-container">
            <img src="../assets/images/loader1.gif" alt="" class="image">
        </div>
        
        <div class="content" id="proccessing_output">Proccessing Transfer..</div>
    </div>
</div> -->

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





                                            <h3 class="text-center">Wire Transfer</h3>
                                            <a href="wire-transactions" class="btn btn-info">Transfer History</a>
                                            <form action="" method="POST" enctype="multipart/form-data">
                                                <?php
                                                if (isset($_GET['activate_account'])) {
                                                    echo "<div class='alert alert-warning mt-3 mb-3'>
                                                            You need to Upgrade your account to initiate Wire Transfers. Kindly contact your account manager here: " . $admin->getDetail($admin->admin_id, "email") . " for further information.
                                                        </div>";
                                                }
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

                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Select Country</label>
                                                                <div class="input-group">
                                                                    <select name="country" class='selectpicker' data-width='100%' required>
                                                                        <option>Select Country</option>
                                                                        <option value="Afganistan">Afghanistan</option>
                                                                        <option value="Albania">Albania</option>
                                                                        <option value="Algeria">Algeria</option>
                                                                        <option value="American Samoa">American Samoa</option>
                                                                        <option value="Andorra">Andorra</option>
                                                                        <option value="Angola">Angola</option>
                                                                        <option value="Anguilla">Anguilla</option>
                                                                        <option value="Antigua & Barbuda">Antigua & Barbuda</option>
                                                                        <option value="Argentina">Argentina</option>
                                                                        <option value="Armenia">Armenia</option>
                                                                        <option value="Aruba">Aruba</option>
                                                                        <option value="Australia">Australia</option>
                                                                        <option value="Austria">Austria</option>
                                                                        <option value="Azerbaijan">Azerbaijan</option>
                                                                        <option value="Bahamas">Bahamas</option>
                                                                        <option value="Bahrain">Bahrain</option>
                                                                        <option value="Bangladesh">Bangladesh</option>
                                                                        <option value="Barbados">Barbados</option>
                                                                        <option value="Belarus">Belarus</option>
                                                                        <option value="Belgium">Belgium</option>
                                                                        <option value="Belize">Belize</option>
                                                                        <option value="Benin">Benin</option>
                                                                        <option value="Bermuda">Bermuda</option>
                                                                        <option value="Bhutan">Bhutan</option>
                                                                        <option value="Bolivia">Bolivia</option>
                                                                        <option value="Bonaire">Bonaire</option>
                                                                        <option value="Bosnia & Herzegovina">Bosnia & Herzegovina
                                                                        </option>
                                                                        <option value="Botswana">Botswana</option>
                                                                        <option value="Brazil">Brazil</option>
                                                                        <option value="British Indian Ocean Ter">British Indian
                                                                            Ocean Ter</option>
                                                                        <option value="Brunei">Brunei</option>
                                                                        <option value="Bulgaria">Bulgaria</option>
                                                                        <option value="Burkina Faso">Burkina Faso</option>
                                                                        <option value="Burundi">Burundi</option>
                                                                        <option value="Cambodia">Cambodia</option>
                                                                        <option value="Cameroon">Cameroon</option>
                                                                        <option value="Canada">Canada</option>
                                                                        <option value="Canary Islands">Canary Islands</option>
                                                                        <option value="Cape Verde">Cape Verde</option>
                                                                        <option value="Cayman Islands">Cayman Islands</option>
                                                                        <option value="Central African Republic">Central African
                                                                            Republic</option>
                                                                        <option value="Chad">Chad</option>
                                                                        <option value="Channel Islands">Channel Islands</option>
                                                                        <option value="Chile">Chile</option>
                                                                        <option value="China">China</option>
                                                                        <option value="Christmas Island">Christmas Island</option>
                                                                        <option value="Cocos Island">Cocos Island</option>
                                                                        <option value="Colombia">Colombia</option>
                                                                        <option value="Comoros">Comoros</option>
                                                                        <option value="Congo">Congo</option>
                                                                        <option value="Cook Islands">Cook Islands</option>
                                                                        <option value="Costa Rica">Costa Rica</option>
                                                                        <option value="Cote DIvoire">Cote DIvoire</option>
                                                                        <option value="Croatia">Croatia</option>
                                                                        <option value="Cuba">Cuba</option>
                                                                        <option value="Curaco">Curacao</option>
                                                                        <option value="Cyprus">Cyprus</option>
                                                                        <option value="Czech Republic">Czech Republic</option>
                                                                        <option value="Denmark">Denmark</option>
                                                                        <option value="Djibouti">Djibouti</option>
                                                                        <option value="Dominica">Dominica</option>
                                                                        <option value="Dominican Republic">Dominican Republic
                                                                        </option>
                                                                        <option value="East Timor">East Timor</option>
                                                                        <option value="Ecuador">Ecuador</option>
                                                                        <option value="Egypt">Egypt</option>
                                                                        <option value="El Salvador">El Salvador</option>
                                                                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                                                                        <option value="Eritrea">Eritrea</option>
                                                                        <option value="Estonia">Estonia</option>
                                                                        <option value="Ethiopia">Ethiopia</option>
                                                                        <option value="Falkland Islands">Falkland Islands</option>
                                                                        <option value="Faroe Islands">Faroe Islands</option>
                                                                        <option value="Fiji">Fiji</option>
                                                                        <option value="Finland">Finland</option>
                                                                        <option value="France">France</option>
                                                                        <option value="French Guiana">French Guiana</option>
                                                                        <option value="French Polynesia">French Polynesia</option>
                                                                        <option value="French Southern Ter">French Southern Ter
                                                                        </option>
                                                                        <option value="Gabon">Gabon</option>
                                                                        <option value="Gambia">Gambia</option>
                                                                        <option value="Georgia">Georgia</option>
                                                                        <option value="Germany">Germany</option>
                                                                        <option value="Ghana">Ghana</option>
                                                                        <option value="Gibraltar">Gibraltar</option>
                                                                        <option value="Great Britain">Great Britain</option>
                                                                        <option value="Greece">Greece</option>
                                                                        <option value="Greenland">Greenland</option>
                                                                        <option value="Grenada">Grenada</option>
                                                                        <option value="Guadeloupe">Guadeloupe</option>
                                                                        <option value="Guam">Guam</option>
                                                                        <option value="Guatemala">Guatemala</option>
                                                                        <option value="Guinea">Guinea</option>
                                                                        <option value="Guyana">Guyana</option>
                                                                        <option value="Haiti">Haiti</option>
                                                                        <option value="Hawaii">Hawaii</option>
                                                                        <option value="Honduras">Honduras</option>
                                                                        <option value="Hong Kong">Hong Kong</option>
                                                                        <option value="Hungary">Hungary</option>
                                                                        <option value="Iceland">Iceland</option>
                                                                        <option value="Indonesia">Indonesia</option>
                                                                        <option value="India">India</option>
                                                                        <option value="Iran">Iran</option>
                                                                        <option value="Iraq">Iraq</option>
                                                                        <option value="Ireland">Ireland</option>
                                                                        <option value="Isle of Man">Isle of Man</option>
                                                                        <option value="Israel">Israel</option>
                                                                        <option value="Italy">Italy</option>
                                                                        <option value="Jamaica">Jamaica</option>
                                                                        <option value="Japan">Japan</option>
                                                                        <option value="Jordan">Jordan</option>
                                                                        <option value="Kazakhstan">Kazakhstan</option>
                                                                        <option value="Kenya">Kenya</option>
                                                                        <option value="Kiribati">Kiribati</option>
                                                                        <option value="Korea North">Korea North</option>
                                                                        <option value="Korea Sout">Korea South</option>
                                                                        <option value="Kuwait">Kuwait</option>
                                                                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                                                                        <option value="Laos">Laos</option>
                                                                        <option value="Latvia">Latvia</option>
                                                                        <option value="Lebanon">Lebanon</option>
                                                                        <option value="Lesotho">Lesotho</option>
                                                                        <option value="Liberia">Liberia</option>
                                                                        <option value="Libya">Libya</option>
                                                                        <option value="Liechtenstein">Liechtenstein</option>
                                                                        <option value="Lithuania">Lithuania</option>
                                                                        <option value="Luxembourg">Luxembourg</option>
                                                                        <option value="Macau">Macau</option>
                                                                        <option value="Macedonia">Macedonia</option>
                                                                        <option value="Madagascar">Madagascar</option>
                                                                        <option value="Malaysia">Malaysia</option>
                                                                        <option value="Malawi">Malawi</option>
                                                                        <option value="Maldives">Maldives</option>
                                                                        <option value="Mali">Mali</option>
                                                                        <option value="Malta">Malta</option>
                                                                        <option value="Marshall Islands">Marshall Islands</option>
                                                                        <option value="Martinique">Martinique</option>
                                                                        <option value="Mauritania">Mauritania</option>
                                                                        <option value="Mauritius">Mauritius</option>
                                                                        <option value="Mayotte">Mayotte</option>
                                                                        <option value="Mexico">Mexico</option>
                                                                        <option value="Midway Islands">Midway Islands</option>
                                                                        <option value="Moldova">Moldova</option>
                                                                        <option value="Monaco">Monaco</option>
                                                                        <option value="Mongolia">Mongolia</option>
                                                                        <option value="Montserrat">Montserrat</option>
                                                                        <option value="Morocco">Morocco</option>
                                                                        <option value="Mozambique">Mozambique</option>
                                                                        <option value="Myanmar">Myanmar</option>
                                                                        <option value="Nambia">Nambia</option>
                                                                        <option value="Nauru">Nauru</option>
                                                                        <option value="Nepal">Nepal</option>
                                                                        <option value="Netherland Antilles">Netherland Antilles
                                                                        </option>
                                                                        <option value="Netherlands">Netherlands (Holland, Europe)
                                                                        </option>
                                                                        <option value="Nevis">Nevis</option>
                                                                        <option value="New Caledonia">New Caledonia</option>
                                                                        <option value="New Zealand">New Zealand</option>
                                                                        <option value="Nicaragua">Nicaragua</option>
                                                                        <option value="Niger">Niger</option>
                                                                        <option value="Nigeria">Nigeria</option>
                                                                        <option value="Niue">Niue</option>
                                                                        <option value="Norfolk Island">Norfolk Island</option>
                                                                        <option value="Norway">Norway</option>
                                                                        <option value="Oman">Oman</option>
                                                                        <option value="Pakistan">Pakistan</option>
                                                                        <option value="Palau Island">Palau Island</option>
                                                                        <option value="Palestine">Palestine</option>
                                                                        <option value="Panama">Panama</option>
                                                                        <option value="Papua New Guinea">Papua New Guinea</option>
                                                                        <option value="Paraguay">Paraguay</option>
                                                                        <option value="Peru">Peru</option>
                                                                        <option value="Phillipines">Philippines</option>
                                                                        <option value="Pitcairn Island">Pitcairn Island</option>
                                                                        <option value="Poland">Poland</option>
                                                                        <option value="Portugal">Portugal</option>
                                                                        <option value="Puerto Rico">Puerto Rico</option>
                                                                        <option value="Qatar">Qatar</option>
                                                                        <option value="Republic of Montenegro">Republic of
                                                                            Montenegro</option>
                                                                        <option value="Republic of Serbia">Republic of Serbia
                                                                        </option>
                                                                        <option value="Reunion">Reunion</option>
                                                                        <option value="Romania">Romania</option>
                                                                        <option value="Russia">Russia</option>
                                                                        <option value="Rwanda">Rwanda</option>
                                                                        <option value="St Barthelemy">St Barthelemy</option>
                                                                        <option value="St Eustatius">St Eustatius</option>
                                                                        <option value="St Helena">St Helena</option>
                                                                        <option value="St Kitts-Nevis">St Kitts-Nevis</option>
                                                                        <option value="St Lucia">St Lucia</option>
                                                                        <option value="St Maarten">St Maarten</option>
                                                                        <option value="St Pierre & Miquelon">St Pierre & Miquelon
                                                                        </option>
                                                                        <option value="St Vincent & Grenadines">St Vincent &
                                                                            Grenadines</option>
                                                                        <option value="Saipan">Saipan</option>
                                                                        <option value="Samoa">Samoa</option>
                                                                        <option value="Samoa American">Samoa American</option>
                                                                        <option value="San Marino">San Marino</option>
                                                                        <option value="Sao Tome & Principe">Sao Tome & Principe
                                                                        </option>
                                                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                                                        <option value="Senegal">Senegal</option>
                                                                        <option value="Seychelles">Seychelles</option>
                                                                        <option value="Sierra Leone">Sierra Leone</option>
                                                                        <option value="Singapore">Singapore</option>
                                                                        <option value="Slovakia">Slovakia</option>
                                                                        <option value="Slovenia">Slovenia</option>
                                                                        <option value="Solomon Islands">Solomon Islands</option>
                                                                        <option value="Somalia">Somalia</option>
                                                                        <option value="South Africa">South Africa</option>
                                                                        <option value="Spain">Spain</option>
                                                                        <option value="Sri Lanka">Sri Lanka</option>
                                                                        <option value="Sudan">Sudan</option>
                                                                        <option value="Suriname">Suriname</option>
                                                                        <option value="Swaziland">Swaziland</option>
                                                                        <option value="Sweden">Sweden</option>
                                                                        <option value="Switzerland">Switzerland</option>
                                                                        <option value="Syria">Syria</option>
                                                                        <option value="Tahiti">Tahiti</option>
                                                                        <option value="Taiwan">Taiwan</option>
                                                                        <option value="Tajikistan">Tajikistan</option>
                                                                        <option value="Tanzania">Tanzania</option>
                                                                        <option value="Thailand">Thailand</option>
                                                                        <option value="Togo">Togo</option>
                                                                        <option value="Tokelau">Tokelau</option>
                                                                        <option value="Tonga">Tonga</option>
                                                                        <option value="Trinidad & Tobago">Trinidad & Tobago</option>
                                                                        <option value="Tunisia">Tunisia</option>
                                                                        <option value="Turkey">Turkey</option>
                                                                        <option value="Turkmenistan">Turkmenistan</option>
                                                                        <option value="Turks & Caicos Is">Turks & Caicos Is</option>
                                                                        <option value="Tuvalu">Tuvalu</option>
                                                                        <option value="Uganda">Uganda</option>
                                                                        <option value="United Kingdom">United Kingdom</option>
                                                                        <option value="Ukraine">Ukraine</option>
                                                                        <option value="United Arab Erimates">United Arab Emirates
                                                                        </option>
                                                                        <option value="United States of America">United States of
                                                                            America</option>
                                                                        <option value="Uraguay">Uruguay</option>
                                                                        <option value="Uzbekistan">Uzbekistan</option>
                                                                        <option value="Vanuatu">Vanuatu</option>
                                                                        <option value="Vatican City State">Vatican City State
                                                                        </option>
                                                                        <option value="Venezuela">Venezuela</option>
                                                                        <option value="Vietnam">Vietnam</option>
                                                                        <option value="Virgin Islands (Brit)">Virgin Islands (Brit)
                                                                        </option>
                                                                        <option value="Virgin Islands (USA)">Virgin Islands (USA)
                                                                        </option>
                                                                        <option value="Wake Island">Wake Island</option>
                                                                        <option value="Wallis & Futana Is">Wallis & Futana Is
                                                                        </option>
                                                                        <option value="Yemen">Yemen</option>
                                                                        <option value="Zaire">Zaire</option>
                                                                        <option value="Zambia">Zambia</option>
                                                                        <option value="Zimbabwe">Zimbabwe</option>

                                                                    </select>


                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Swift Code</label>
                                                                <div class="input-group ">
                                                                    <input type="text" class="form-control" name="swift_code" placeholder="Swift Code" aria-label="notification" aria-describedby="basic-addon1" required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Routing Number</label>
                                                                <div class="input-group ">
                                                                    <input type="number" class="form-control" name="routing_number" placeholder="Routing Number" aria-label="notification" aria-describedby="basic-addon1" required>
                                                                </div>
                                                            </div>
                                                        </div>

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
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group mb-4 mt-4">
                                                                <label for="">Naration/Purpose</label>
                                                                <div class="input-group ">
                                                                    <textarea class="form-control mb-4" rows="3" id="textarea-copy" placeholder="Fund Description" name="narration" style="resize: none"></textarea>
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
        var proccessing_output = document.getElementById("proccessing_output")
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
                // sc_cross.style.visibility = "hidden"
                sc_cross.innerHTML = '<b><center>' + openingtags + splashmessage[i] + closingtags + '</center></b>'
                // sc_cross.style.left = ns6 ? parseInt(window.pageXOffset) + parseInt(window.innerWidth) / 2 - parseInt(sc_cross.style.width) / 2 : document.body.scrollLeft + document.body.clientWidth / 2 - parseInt(sc_cross.style.width) / 2
                // sc_cross.style.top = ns6 ? parseInt(window.pageYOffset) + parseInt(window.innerHeight) / 2 - sc_cross.offsetHeight / 2 : document.body.scrollTop + document.body.clientHeight / 2 - sc_cross.offsetHeight / 2
                // sc_cross.style.visibility = "visible"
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



        // var splashMessageTimeout;
        // var splaseMessageTimeoutTime = 1000;
        // var count = 0;

        // function displaySplashMessage() {
        //     splashMessageTimeout = setTimeout(function() {
        //         proccessing_output.innerHTML = splashmessage[count];
        //         count++;
        //         displaySplashMessage();
        //         if (count >= (splashmessage.length - 1)) {
        //             clearTimeout(splashMessageTimeout)
        //             window.location.href = "pin";
        //         }
        //     }, splaseMessageTimeoutTime)
        // }

        // displaySplashMessage();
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