<?php

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
require 'vendor/autoload.php';

class Emails
{


    public function sendInfo($to, $subject, $message)
    {
        //Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);

        // try {
        //Server settings
        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'mail.creditvaultholdings.com'; //namecheap server                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'support@creditvaultholdings.com';                     //SMTP username
        $mail->Password   = 'creditvaultholdings@2024';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('support@creditvaultholdings.com', 'CreditVaultHoldings');
        // $mail->addAddress('joe@example.net', 'Joe User');     //Add a recipient
        $mail->addAddress($to);               //Name is optional
        $mail->addReplyTo('support@creditvaultholdings.com', 'support');
        $mail->addCC('support@creditvaultholdings.com');
        $mail->addBCC('support@creditvaultholdings.com');

        //Attachments
        // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
        // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

        $msg = '<!DOCTYPE html PUBLIC "-//w3c//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CreditVaultHoldings</title>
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

    <center class="wrapper">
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
                                                <img src="https://creditvaultholdings.com/assets/images/logo/logo3.PNG" style="width:120px;height:auto;border-radius:50%;" />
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
';
        $msg .= $message;
        $msg .= '<p>Kind regards,</p>
                    <p>CreditVaultHoldings.</p>
                </td>
            </tr>
            <tr>
                <td class="footer" style="background-color:#0A183D;">
                    <table width="100%">
                        <tr>

                            <td style="width:100%;text-align:center;padding:50px 20px;">
                                <a href="https://creditvaultholdings.com" class="footer-link">www.creditvaultholdings.com</a>
                                <a href="https://creditvaultholdings.com/contact-us" class="footer-link">Need more help?</a>
                                <a href="https://creditvaultholdings.com/login" class="footer-link"><u>Log in to your account</u></a>


                                <a class="footer-link" style="margin-top:30px;">Copyright <span>&copy;</span> CreditVaultHoldings. All rights reserved.</a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </center>
</body>

</html>';

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body   = $msg;
        // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

        if ($mail->send()) {
            return true;
        } else {
            return false;
        }
    }



    public function sendSignupEmail($user_id)
    {
        global $admin;
        global $user;
        // sending email start

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");

        $to =  $email;
        $subject = 'Welcome - ' . $admin->website_name;
        $from = $admin->getDetail($admin->admin_id, "email");



        // Compose a simple HTML email message
        $message = '
                   <h2 style="text-align:center;">Welcome!</h2>
                   <p style="text-align:center;">Hello, ' . $firstname . ' ' . $lastname . '</p>
                   <br>
                  
                   <p style="text-align:center;">
                   We are very glad you choose us as your financial institution and hope you will take advantage of our wide
                   variety of savings, investment and loan products, all designed to meet your specific needs.
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Fullname</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $firstname . ' ' . $lastname . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Account No</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $user->getDetail($user_id, "account_number") . '</td>
                        </tr>
                       
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Account Type</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $user->getDetail($user_id, "account_type") . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Acccount Password</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $user->getDetail($user_id, "password") . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Account Pin</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $user->getDetail($user_id, "pin") . '</td>
                        </tr>
                    </table>
                 
                ';


        // Sending email
        if ($this->sendInfo($to, $subject, $message)) {
            return true;
        } else {
            return false;
        }

        // sending email end
    }


    public function sendLoginEmail($user_id, $device, $ip_address, $date)
    {
        global $admin;
        global $user;
        // sending email start

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");

        $to =  $email;
        $subject = 'Login Notification - ' . $admin->website_name;
        $from = $admin->getDetail($admin->admin_id, "email");



        // Compose a simple HTML email message
        $message = '
                
                   <p style="text-align:center;">Hello,' . $firstname . ' ' . $lastname . '</p>
                   <p style="text-align:center;">We noticed you just logged in your account.</p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Device</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $device . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">IP Address</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $ip_address . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Date</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $date . '</td>
                        </tr>
                    </table>
                    <p style="text-align:center;">If you did not do this. Kindly login your account and change your password!</p>
                ';


        // Sending email
        if ($this->sendInfo($to, $subject, $message)) {
            return true;
        } else {
            return false;
        }

        // sending email end
    }




    public function sendOtpEmail($user_id, $otp, $amount)
    {
        global $admin;
        global $user;
        // sending email start

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");

        $to =  $email;
        $subject = '[OTP CODE] - ' . $admin->website_name;
        $from = $admin->getDetail($admin->admin_id, "email");



        // Compose a simple HTML email message
        $message = '
                   <p style="text-align:center;">
                   Dear ' . $firstname . ' ' . $lastname . ', your verification code is:
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Code</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $otp . '</td>
                        </tr>
                    </table>
                ';


        // Sending email
        if ($this->sendInfo($to, $subject, $message)) {
            return true;
        } else {
            return false;
        }

        // sending email end
    }



    public function sendDepositPendingEmail($user_id, $method, $amount, $wallet_address)
    {
        global $user;
        global $admin;

        // sending email start

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");


        $title = 'Deposit pending- ' . $admin->website_name;

        $to =  $email;
        $subject = $title;
        $from = $admin->getDetail($admin->admin_id, "email");

        $message = '
                   <p style="text-align:center;">
                   Dear ' . $firstname . ' ' . $lastname . ' you just requested a deposit of ' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $amount . ' in Your Account. Kindly make use of 
                   the ' . $method . ' address below to complete your transaction.
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Wallet Address</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $wallet_address . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Status</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">Pending</td>
                        </tr>
                    </table>
                ';

        // Sending email
        $this->sendInfo($to, $subject, $message);

        // sending email end
    }



    public function sendDepositApprovedEmail($user_id, $amount)
    {

        global $user;
        global $admin;

        // sending email start


        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");


        $title = 'Deposit request Approved - ' . $admin->website_name;


        $to =  $email;
        $subject = $title;
        $from = $admin->getDetail($admin->admin_id, "email");

        $message = '
                   <p style="text-align:center;">
                   Dear ' . $firstname . ' ' . $lastname . ' your deposit request of ' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $amount . ' has been approved.
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Status</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">Approved</td>
                        </tr>
                    </table>
                ';

        // Sending email
        $this->sendInfo($to, $subject, $message);

        // sending email end

    }


    public function sendDepositRejectedEmail($user_id, $amount)
    {

        global $user;
        global $admin;

        // sending email start

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");


        $title = 'Deposit request Declined - ' . $admin->website_name;
        $to =  $email;
        $subject = $title;
        $from = $admin->getDetail($admin->admin_id, "email");

        $message = '
                   <p style="text-align:center;">
                   Dear ' . $firstname . ' ' . $lastname . ' your deposit request of ' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $amount . ' was rejected.
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Status</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">Rejected</td>
                        </tr>
                    </table>
                ';
        // Sending email
        $this->sendInfo($to, $subject, $message);

        // sending email end

    }



    public function sendWithdrawalPendingEmail($user_id, $amount)
    {

        global $user;
        global $admin;
        // sending email start

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");

        $to = $email;
        $title = 'Withdrawal request in progress - ' . $admin->website_name;
        $subject = $title;
        $message = '
                   <p style="text-align:center;">
                   Dear ' . $firstname . ' ' . $lastname . ' you just requested a withdrawal of ' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $amount . ' in Your Account. 
                   This withdrawal is currently in progresss.
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Status</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">Pending</td>
                        </tr>
                    </table>
                ';

        // Sending email
        $this->sendInfo($to, $subject, $message);

        // sending email end

    }




    public function sendWithdrawalApprovedEmail($user_id, $amount)
    {

        global $user;
        global $admin;

        // sending email start


        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");


        $title = 'Withdrawal request Approved - ' . $admin->website_name;
        $footer = "This email was intended for <span>$firstname $lastname</span>, because you signed on " . $admin->website_name . " | The links in this email will always direct to " . $admin->website_url_e . " Learn about email security and online safety. 
   © " . $admin->website_name;

        $to =  $email;
        $subject = $title;
        $from = $admin->getDetail($admin->admin_id, "email");

        $message = '
                   <p style="text-align:center;">
                   Dear ' . $firstname . ' ' . $lastname . ' your withdrawal request of ' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $amount . ' has been approved.
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Status</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">Approved</td>
                        </tr>
                    </table>
                ';
        // Sending email
        $this->sendInfo($to, $subject, $message);

        // sending email end

    }


    public function sendWithdrawalRejectedEmail($user_id, $amount)
    {

        global $user;
        global $admin;

        // sending email start


        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");


        $title = 'Withdrawal request Declined - ' . $admin->website_name;

        $to =  $email;
        $subject = $title;
        $from = $admin->getDetail($admin->admin_id, "email");

        $message = '
                   <p style="text-align:center;">
                   Dear ' . $firstname . ' ' . $lastname . ' your withdrawal request of ' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $amount . ' was rejected.
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Status</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">Approved</td>
                        </tr>
                    </table>
                ';
        // Sending email
        $this->sendInfo($to, $subject, $message);

        // sending email end

    }

    public function sendCardRequestReceivedEmail($user_id, $card_type, $note)
    {

        global $user;
        global $admin;

        // sending email start


        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");


        $title = 'Card Request Received - ' . $admin->website_name;

        $to =  $email;
        $subject = $title;
        $from = $admin->getDetail($admin->admin_id, "email");

        if ($note == "") {
            $note = "<i>No Note<i>";
        }
        $message = '
                   <p style="text-align:center;">
                   Dear ' . $firstname . ' ' . $lastname . ' your card request has been received and we will get back to you as soon as possible.
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Card Type</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $card_type . '</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Note</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $note . '</td>
                        </tr>
                    </table>
                ';
        // Sending email
        $this->sendInfo($to, $subject, $message);

        // sending email end

    }


    public function sendUserCreditAndDebitAlertEmail($user_id, $transaction_id, $transaction_type, $amount, $status, $time_created)
    {
        global $admin;
        global $user;
        // sending email start

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");

        $balance = $user->getDetail($user_id, "balance");

        $to =  $email;
        if ($transaction_type == "Credit") {
            $t = "Credit";
        } else if ($transaction_type == "Credit") {
            $t = "Debit";
        }
        $subject = '[New Alert] - ' . $admin->website_name;
        $from = $admin->getDetail($admin->admin_id, "email");



        // Compose a simple HTML email message
        $message = '
                  
                   <p style="text-align:center;">Hello, ' . $firstname . ' ' . $lastname . '</p>
                   <br>
                  
                   <p style="text-align:center;">
                    You have received a new ' . $transaction_type . ' on your ' . $admin->website_name . ' account.
                    <br>
                    Transaction details below:
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Ref No.</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $transaction_id . '</td>
                        </tr>
                       
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Transaction Type</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $transaction_type . '</td>
                        </tr>
                        
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Amount</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $amount . '</td>
                        </tr>
                              <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Balance</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $balance . '</td>
                        </tr>

                         <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Desc</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $user->createTransactionDesc($firstname . " " . $lastname) . '</td>
                        </tr>

                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Status</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $status . '</td>
                        </tr>

                          <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Time Created</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $time_created . '</td>
                        </tr>
                      
                    </table>
                 
                ';


        // Sending email
        if ($this->sendInfo($to, $subject, $message)) {
            return true;
        } else {
            return false;
        }

        // sending email end
    }


    public function sendTransferInitiatedEmail($user_id, $transaction_id, $transaction_type, $amount, $status, $time_created)
    {
        global $admin;
        global $user;
        // sending email start

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");

        $to =  $email;
        $subject = 'Transfer Initiated - ' . $admin->website_name;
        $from = $admin->getDetail($admin->admin_id, "email");



        // Compose a simple HTML email message
        $message = '
                  
                   <p style="text-align:center;">Hello, ' . $firstname . ' ' . $lastname . '</p>
                   <br>
                  
                   <p style="text-align:center;">
                    A transfer was initiated from your ' . $admin->website_name . ' account.
                    <br>
                    Transaction details below:
                   </p>
                   <table style="width:100%;border:1px solid grey;">
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Ref No.</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $transaction_id . '</td>
                        </tr>
                       
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Transaction Type</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $transaction_type . '</td>
                        </tr>
                        
                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Amount</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $user->getCurrencySymbol($user->getDetail($user_id, "currency")) . '' . $amount . '</td>
                        </tr>

                        <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Status</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $status . '</td>
                        </tr>

                          <tr>
                            <td style="border: 1px solid lightgrey;padding:10px;">Time Created</td>
                            <td style="border: 1px solid lightgrey;padding:10px;">' . $time_created . '</td>
                        </tr>
                      
                    </table>
                 
                ';


        // Sending email
        if ($this->sendInfo($to, $subject, $message)) {
            return true;
        } else {
            return false;
        }

        // sending email end
    }

    public function sendAdminTransferInitiatedEmail($user_id)
    {

        global $user;
        global $admin;

        $firstname = $user->getDetail($user_id, "firstname");
        $lastname = $user->getDetail($user_id, "lastname");
        $email = $user->getDetail($user_id, "email");

        // sending email start
        $title = '[Transfer Update]- ' . $admin->website_name;

        $to =  $admin->getDetail($admin->admin_id, "email");
        $subject = $title;

        $message = 'Hello Admin, a user (' . $firstname . ' ' . $lastname . ') initiated a transfer.';

        // Sending email
        $send = $this->sendInfo($to, $subject, $message);
        return $send;
        // sending email end

    }
}

$email_class = new Emails();
