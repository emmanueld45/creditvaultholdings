<?php
include 'classes/database.class.php';
include 'classes/admin.class.php';
include 'classes/emails.class.php';
include 'classes/users.class.php';

// $user->createUser("1234", "john123", "John", "Doe", "john@gmail.com", "0902726522", "United States", "1234", "default.svg", "USD", "Savings", "Student", "Olive road", "Gibson avenue", "MaryLand", "Atlanta", "100373", "12345", "2023-09-12", "idfront.jpg", "idback.jpg");
// echo $user->createAccountNumber();
// print_r($_SERVER['REMOTE_ADDR']);

// function visitorIP()
// {
//     //Check if visitor is from shared network 
//     if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
//         $vIP = $_SERVER['HTTP_CLIENT_IP'];
//     }
//     //Check if visitor is using a proxy 
//     elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
//         $vIP = $_SERVER['HTTP_X_FORWARDED_FOR'];
//     }
//     //check for the remote address of visitor.  
//     else {
//         $vIP = $_SERVER['REMOTE_ADDR'];
//     }
//     return $vIP;
// }
// $vIP = visitorIP();
// echo 'The visitors Real address : ' . $vIP;

// function getUserIP()
// {
//     // Get real visitor IP behind CloudFlare network
//     if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
//         $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
//         $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
//     }
//     $client  = @$_SERVER['HTTP_CLIENT_IP'];
//     $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
//     $remote  = $_SERVER['REMOTE_ADDR'];

//     if (filter_var($client, FILTER_VALIDATE_IP)) {
//         $ip = $client;
//     } elseif (filter_var($forward, FILTER_VALIDATE_IP)) {
//         $ip = $forward;
//     } else {
//         $ip = $remote;
//     }

//     return $ip;
// }


// $user_ip = getUserIP();

// echo $user_ip; // Output IP address [Ex: 177.87.193.134]

// $current_page = $_SERVER['SCRIPT_NAME'];
// $current_page = substr($current_page, 1);
// $current_page = explode("/", $current_page);
// $current_page = explode(".", $current_page[1]);
// $current_page = $current_page[0];
// echo $current_page;

// $user->addCreditDebitTransaction(uniqid(), "1234", "Debit", 50, "Business", "In Progress");

// echo $_SERVER['HTTP_USER_AGENT'];

// $email_class->sendSignupEmail("1234");

// echo $admin->createOtpCode();
// $user->addCardRequest("1234", "Credit Card", "Just bring it");

// $result = $db->setQuery("SELECT * FROM users WHERE email='emmyswebdesign@gmail.com';");
// $row = mysqli_fetch_assoc($result);
// print_r($row);