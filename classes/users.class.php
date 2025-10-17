<?php

class User
{
    public $user_id;



    public function accountNumberExists($account_number)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM users WHERE account_number='$account_number';");
        $numrows = mysqli_num_rows($result);

        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }


    public function createAccountNumber()
    {
        $nums = str_shuffle("12345678901234567890");



        $cutnums = substr($nums, 0, 8);

        $result = $cutnums;

        $final_result = "99" . str_shuffle($result);

        while (true) {
            if ($this->accountNumberExists($final_result)) {
                $this->createAccountNumber();
            } else {
                return  $final_result;
            }
        }
    }


    public function createReferralCode()
    {
        $alph = str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ");
        $nums = str_shuffle("12345678901234567890");
        if (strlen($alph) > 3) {
            $cutalph = substr($alph, 0, 3);

            $alph = $cutalph;
        }

        if (strlen($nums) > 3) {
            $cutnums = substr($nums, 0, 3);

            $nums = $cutnums;
        }

        $result = $alph . $nums;
        $final_result = str_shuffle($result);

        while (true) {
            if ($this->referralCodeIsValid($final_result)) {
                $this->createReferralCode();
            } else {
                return  $final_result;
            }
        }
    }



    public function createUser($user_id, $username, $firstname, $lastname, $email, $phone, $country, $password, $image, $currency, $account_type, $occupation, $street_address, $apartment, $city, $state, $zip_code, $ssn, $date_of_birth, $id_front, $id_back)
    {
        global $db;

        $account_number = $this->createAccountNumber();
        $balance = 0;
        $loan_balance = 0;
        $pending_balance = 0;
        $account_limit = 500000;

        $verification_status = "Not Verified";
        // $image = "default.svg";
        $status = "Active";
        $referral_code = $this->createReferralCode();
        $time = time();
        $a = date("h");
        $b = $a - 1;
        $c = date("i A");
        $time_created = date("M,d,Y h:i A");
        $date = date("d-m-y");
        $pin = RAND(1000, 9999);

        $last_login_ip = $this->getVisitorIP();
        $last_login_device = $_SERVER['HTTP_USER_AGENT'];


        $result = $db->setQuery("INSERT INTO users (user_id, account_number, username, firstname, lastname, email, phone, country, password, image, balance, loan_balance, pending_balance, account_limit, currency, account_type, occupation, street_address, apartment, city, state, zip_code, ssn, date_of_birth, id_front, id_back, pin, status, referral_code,  time, date, time_created, verification_status, last_login, last_login_ip, last_login_device) VALUES ('$user_id', '$account_number', '$username', '$firstname', '$lastname', '$email', '$phone', '$country', '$password', '$image', '$balance', '$loan_balance', '$pending_balance', '$account_limit', '$currency', '$account_type', '$occupation', '$street_address', '$apartment', '$city', '$state', '$zip_code', '$ssn', '$date_of_birth', '$id_front', '$id_back', '$pin', '$status', '$referral_code', '$time', '$date', '$time_created', '$verification_status', '$time_created', '$last_login_ip','$last_login_device');");
        return $result;
    }


    public function getDetail($user_id, $detail)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM users WHERE user_id='$user_id';");
        $row = mysqli_fetch_assoc($result);
        $detail = $row[$detail];

        return $detail;
    }


    public function setDetail($user_id, $field, $detail)
    {
        global $db;

        $result = $db->setQuery("UPDATE users SET $field='$detail' WHERE user_id='$user_id';");

        if ($result) {
            return true;
        } else {
            return false;
        }
    }


    public function updateDetail($userid, $detail, $value, $op)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM users WHERE user_id='$userid';");
        $row = mysqli_fetch_assoc($result);
        $old_value = $row[$detail];

        if ($op == "+") {
            $new_value = $old_value + $value;
        } else if ($op == "-") {
            $new_value = $old_value - $value;
        }

        $result1 = $db->setQuery("UPDATE users SET $detail='$new_value' WHERE user_id='$userid';");
        if ($result) {
            return true;
        } else {
            return false;
        }
    }


    public function userIdExists($user_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM users WHERE user_id='$user_id';");
        $numrows = mysqli_num_rows($result);

        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function userEmailExists($email)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM users WHERE email='$email';");
        $numrows = mysqli_num_rows($result);

        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function addWithdrawal($withdrawal_id, $user_id, $amount, $payment_method, $payment_details)
    {
        global $db;
        $status = "Pending";
        $time = time();
        $date = date("d-m-y");
        $time_created = date("M,d,Y h:i A");

        $result = $db->setQuery("INSERT INTO withdrawals (withdrawal_id, user_id, amount, payment_method, payment_details, status, time, date, time_created) VALUES ('$withdrawal_id', '$user_id', '$amount', '$payment_method', '$payment_details', '$status','$time', '$date', '$time_created');");

        if ($result) {
            return true;
        } else {
            return false;
        }
    }


    public function referralCodeIsValid($referral_code)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM users WHERE referral_code='$referral_code';");
        $numrows = mysqli_num_rows($result);

        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function hasReferredSomeone($user_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM referrals WHERE referrer_id='$user_id';");
        $numrows = mysqli_num_rows($result);

        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function wasReferred($user_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM referrals WHERE referred_id='$user_id';");
        $numrows = mysqli_num_rows($result);

        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }
    public function getReferrerId($referred_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM referrals WHERE referred_id='$referred_id';");
        $row = mysqli_fetch_assoc($result);

        return $row['referrer_id'];
    }

    public function getReferredId($referrer_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM referrals WHERE referrer_id='$referrer_id';");
        $row = mysqli_fetch_assoc($result);

        return $row['referred_id'];
    }




    public function getReferralIdFromReferralCode($referral_code)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM users WHERE referral_code='$referral_code';");
        $row = mysqli_fetch_assoc($result);

        return $row['user_id'];
    }



    public function addReferral($referrer_id, $referred_id)
    {
        global $db;

        $result = $db->setQuery("INSERT INTO referrals (referrer_id, referred_id) VALUES ('$referrer_id', '$referred_id')");
        if ($result) {
            return true;
        } else {
            return false;
        }
    }


    public function getTotalApproved($user_id)
    {
        global $db;

        $total = 0;
        $result = $db->setQuery("SELECT * FROM deposits WHERE user_id='$user_id' AND status='Approved';");
        $numrows = mysqli_num_rows($result);
        if ($numrows != 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $total += $row['amount'];
            }
        }
        return $total;
    }






    public function addDeposit($deposit_id, $user_id, $deposit_type, $amount, $coin_type, $wallet_address, $image)
    {
        global $db;

        // $deposit_id = uniqid();
        $status = "Pending";
        $time = time();
        $time_created = date("M,d,Y h:i A");
        $result = $db->setQuery("INSERT INTO deposits (deposit_id, user_id, deposit_type, coin_type, wallet_address, amount, image, status, time, time_created) VALUES ('$deposit_id', '$user_id', '$deposit_type', '$coin_type', '$wallet_address', '$amount', '$image', '$status', '$time', '$time_created');");
        if ($result) {
            return $deposit_id;
        } else {
            return false;
        }
    }

    public function addCreditDebitTransaction($transaction_id, $user_id, $transaction_type, $amount, $description, $status, $date = "")
    {
        global $db;

        // $deposit_id = uniqid();
        // $status = "In Progress";
        $time = time();
        if ($date == "") {
            $date = "20" . date("y-m-d");
        }
        $time_created = date("M,d,Y h:i A");
        $result = $db->setQuery("INSERT INTO credit_debit_transactions (transaction_id, user_id, transaction_type, amount, description, status, time, date, time_created) VALUES ('$transaction_id', '$user_id', '$transaction_type', '$amount', '$description', '$status', '$time', '$date', '$time_created');");
    }

    public function addDomesticTransfer($transfer_id, $user_id, $amount, $account_name, $bank_name, $account_number, $account_type, $narration)
    {
        global $db;

        $status = "In Progress";
        $time = time();
        $time_created = date("M,d,Y h:i A");
        $result = $db->setQuery("INSERT INTO domestic_transfers (transfer_id, user_id, amount, account_name, bank_name, account_number, account_type, narration, status, time, time_created) VALUES ('$transfer_id', '$user_id', '$amount', '$account_name', '$bank_name', '$account_number', '$account_type', '$narration', '$status', '$time', '$time_created');");
    }

    public function addWireTransfer($transfer_id, $user_id, $amount, $account_name, $bank_name, $account_number, $account_type, $narration, $country, $swift_code, $routing_number)
    {
        global $db;

        $status = "In Progress";
        $time = time();
        $time_created = date("M,d,Y h:i A");
        $result = $db->setQuery("INSERT INTO wire_transfers (transfer_id, user_id, amount, account_name, bank_name, account_number, account_type, narration, country, swift_code, routing_number, status, time, time_created) VALUES ('$transfer_id', '$user_id', '$amount', '$account_name', '$bank_name', '$account_number', '$account_type', '$narration', '$country', '$swift_code', '$routing_number', '$status', '$time', '$time_created');");
    }

    public function addLoan($loan_id, $user_id, $amount, $purpose)
    {
        global $db;

        $status = "Pending";
        $time = time();
        $time_created = date("M,d,Y h:i A");
        $result = $db->setQuery("INSERT INTO loans (loan_id, user_id, amount, purpose, status, time, time_created) VALUES ('$loan_id', '$user_id', '$amount', '$purpose', '$status', '$time', '$time_created');");
    }

    public function depositExists($deposit_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM deposits WHERE deposit_id='$deposit_id';");
        $numrows = mysqli_num_rows($result);
        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }


    public function sendNotification($user_id, $title, $message)
    {
        global $db;

        $status = "Not Seen";
        $time = time();
        $time_created = date("M,d,Y h:i A");
        $result = $db->setQuery("INSERT INTO notifications (user_id, title, message, status, time_created) VALUES ('$user_id', '$title', '$message', '$status', '$time_created');");

        return $result;
    }

    public function getTotalNumUnseenNotifications($user_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM notifications WHERE user_id='$user_id' and status='Not Seen';");
        $numrows = mysqli_num_rows($result);
        return $numrows;
    }

    public function passwordResetKeyIsValid($key_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM password_reset_keys WHERE key_id='$key_id' and status='unused';");
        $numrows = mysqli_num_rows($result);
        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function addCardRequest($user_id, $card_type, $note)
    {
        global $db;

        $time = time();
        $date = date("m-d-y");
        $time_created = date("M,d,Y h:i A");
        $result = $db->setQuery("INSERT INTO card_requests (user_id, card_type, note, time, date, time_created) VALUES ('$user_id', '$card_type', '$note', '$time', '$date', '$time_created');");
    }

    public function getCurrencySymbol($currency)
    {
        if ($currency == "USD") {
            return "$";
        } else if ($currency == "EURO") {
            return "€";
        } else if ($currency == "YUAN") {
            return "¥";
        } else if ($currency == "GBP") {
            return "£";
        } else if ($currency == "CAD") {
            return "$";
        }
    }

    public function getVisitorIP()
    {
        $vIP = "...";
        //Check if visitor is from shared network 
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $vIP = $_SERVER['HTTP_CLIENT_IP'];
        }
        //Check if visitor is using a proxy 
        else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $vIP = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        //check for the remote address of visitor.  
        else {
            $vIP = $_SERVER['REMOTE_ADDR'];
        }
        return $vIP;
    }

    public function transactionIdExists($transaction_id)
    {
        global $db;

        $result = $db->setQuery("SELECT * FROM credit_debit_transactions WHERE transaction_id='$transaction_id';");
        $numrows = mysqli_num_rows($result);

        if ($numrows > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function createTransactionId()
    {
        $nums = str_shuffle("12345678901234567890ABCDEFGHIJKLMNOPQRSTUVWXYZABCDEFGHIJKLMNOPQRSTUVWXYZ");



        $cutnums = substr($nums, 0, 4);

        $result = $cutnums;

        $final_result = "CVH_" . str_shuffle($result);

        while (true) {
            if ($this->transactionIdExists($final_result)) {
                $this->createTransactionId();
            } else {
                return  $final_result;
            }
        }
    }

    public function createTransactionDesc($name)
    {
        $nums = str_shuffle("12345678901234567890ABCDEFGHIJKLMNOPQRSTUVWXYZ");



        $cutnums = substr($nums, 0, 13);

        $result = $cutnums;

        $name = strtoupper($name);

        $final_result = "HORIZON/" . $name . "/" . str_shuffle($result);

        return $final_result;
    }
}

$user = new User();
