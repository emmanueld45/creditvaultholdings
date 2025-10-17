<?php
session_start();

include '../classes/database.class.php';
include '../classes/admin.class.php';
include '../classes/users.class.php';
include '../classes/emails.class.php';

if (!isset($_SESSION['admin_id'])) {
    $admin->goTo("login", "invalid_user");
}

if (!isset($_GET['user_id'])) {
    $admin->goTo("./", "invalid_user");
}

$admin_id = $_SESSION['admin_id'];

$user_id = $_GET['user_id'];



if (isset($_GET['update_balance'])) {

    $user->setDetail($user_id, "balance", mysqli_real_escape_string($db->conn, $_GET['balance']));
    $user->setDetail($user_id, "loan_balance", mysqli_real_escape_string($db->conn, $_GET['loan_balance']));
    $user->setDetail($user_id, "pending_balance", mysqli_real_escape_string($db->conn, $_GET['pending_balance']));
    $user->setDetail($user_id, "account_limit", mysqli_real_escape_string($db->conn, $_GET['account_limit']));

    $admin->goTo("manage-user", "balance_updated&user_id=$user_id");
}

if (isset($_GET['make_transaction'])) {

    $amount = mysqli_real_escape_string($db->conn, $_GET['amount']);
    $transaction_type = mysqli_real_escape_string($db->conn, $_GET['transaction_type']);
    $description = mysqli_real_escape_string($db->conn, $_GET['description']);
    $status = mysqli_real_escape_string($db->conn, $_GET['status']);
    $date = mysqli_real_escape_string($db->conn, $_GET['date']);

    $time_created = date("M,d,Y h:i A");

    $transaction_id = $user->createTransactionId();

    if ($transaction_type == "Debit") {
        if ($amount <= $user->getDetail($user_id, "balance")) {
            $user->addCreditDebitTransaction(uniqid(), $user_id, "Debit", $amount, $description, "Completed", $date);
            $user->updateDetail($user_id, "balance", $amount, "-");
            $email_class->sendUserCreditAndDebitAlertEmail($user_id, $transaction_id, $transaction_type, $amount, $status, $time_created);
            $admin->goTo("manage-user", "user_id=$user_id&transaction_success");
        } else {
            $admin->goTo("manage-user", "user_id=$user_id&insufficient_debit");
        }
    } else {
        if ($status == "Completed") {
            $user->addCreditDebitTransaction(uniqid(), $user_id, "Credit", $amount, $description, "Completed", $date);
            $user->updateDetail($user_id, "balance", $amount, "+");
            $email_class->sendUserCreditAndDebitAlertEmail($user_id, $transaction_id, $transaction_type, $amount, $status, $time_created);
            $admin->goTo("manage-user", "user_id=$user_id&transaction_success");
        } else {
            $user->addCreditDebitTransaction(uniqid(), $user_id, "Credit", $amount, $description, "In Progress", $date);
            $email_class->sendUserCreditAndDebitAlertEmail($user_id, $transaction_id, $transaction_type, $amount, $status, $time_created);
            $admin->goTo("manage-user", "user_id=$user_id&transaction_success");
        }
    }
}

if (isset($_GET['login_as_user'])) {

    $_SESSION['user_id'] = $user_id;
    $admin->goTo("../account", "login_success");
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Dashboard - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <link href="../assets/css/admin.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <?php include 'header.php'; ?>
    <div id="layoutSidenav">
        <?php include 'sidebar.php'; ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Manage User</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>


                    <br />
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-chart-area me-1"></i> <?php echo $user->getDetail($user_id, "firstname") . " " . $user->getDetail($user_id, "lastname") . "'s"; ?> Information
                                </div>
                                <div class="card-body">
                                    <div>
                                        <img src="../profile-images/<?php echo $user->getDetail($user_id, "image"); ?>" style="width:100px;height:100px;" alt="">
                                    </div>
                                    <br />
                                    Balance: <span>$<?php echo number_format($user->getDetail($user_id, "balance")); ?></span><br />
                                    Loan Balance: <span>$<?php echo number_format($user->getDetail($user_id, "loan_balance")); ?></span><br />

                                    Pending Balance: <span>$<?php echo number_format($user->getDetail($user_id, "pending_balance")); ?></span><br />
                                    Account Limit: <span>$<?php echo number_format($user->getDetail($user_id, "account_limit")); ?></span><br /><br />
                                    <a href="../signup/edit-user?admin&user_id=<?php echo $user_id ?>" class="btn btn-info">Edit User</a>
                                    <a href="manage-user?login_as_user&user_id=<?php echo $user_id; ?>" class="btn btn-primary">Login Account</a>

                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-chart-bar me-1"></i> Update Balance
                                </div>
                                <div class="card-body">
                                    <?php
                                    if (isset($_GET['balance_updated'])) {
                                        echo "<div class='alert alert-success'>Balance updated!</div>";
                                    }


                                    ?>
                                    <form action="" method="GET">
                                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                                        <label for="">Balance</label>
                                        <input type="number" name="balance" value="<?php echo $user->getDetail($user_id, "balance"); ?>" class="form-control mb-2" required>
                                        <label for="">Loan Balance</label>
                                        <input type="number" name="loan_balance" value="<?php echo $user->getDetail($user_id, "loan_balance"); ?>" class="form-control mb-2" required>
                                        <label for="">Pending Balance</label>
                                        <input type="number" name="pending_balance" value="<?php echo $user->getDetail($user_id, "pending_balance"); ?>" class="form-control mb-2" required>

                                        <label for="">Account Limit</label>
                                        <input type="number" name="account_limit" value="<?php echo $user->getDetail($user_id, "account_limit"); ?>" class="form-control mb-2" required>

                                        <button class="btn btn-success" name="update_balance">Update</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br />
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-chart-area me-1"></i> Profile
                                </div>
                                <div class="card-body">
                                    <b>Name:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "firstname") . " " . $user->getDetail($user_id, "lastname"); ?></span>
                                    <hr />
                                    <b>Email:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "email"); ?></span>

                                    <hr />
                                    <b>Username:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "username"); ?></span>

                                    <hr />
                                    <b>Phone:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "phone"); ?></span>

                                    <hr />
                                    <b>Street Address:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "street_address"); ?></span>

                                    <hr />
                                    <b>City:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "city"); ?></span>

                                    <hr />
                                    <b>State:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "state"); ?></span>

                                    <hr />
                                    <b>Country:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "country"); ?></span>

                                    <hr />
                                    <b>SSN:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "ssn"); ?></span>

                                    <hr />
                                    <b>Date of Birth:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "date_of_birth"); ?></span>


                                    <hr />
                                    <b>Registered on:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "time_created"); ?></span>

                                    <hr />
                                    <b>Last Login Time:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "last_login"); ?></span>
                                    <hr />
                                    <b>Last Login IP:</b><br />
                                    <span><?php echo $user->getDetail($user_id, "last_login_ip"); ?></span>
                                    <hr />
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <i class="fas fa-chart-bar me-1"></i> Credit/Debit User
                                </div>
                                <div class="card-body">

                                    <?php
                                    if (isset($_GET['transaction_success'])) {
                                        echo "<div class='alert alert-success'><b>Transaction initiated successfully!</b></div>";
                                    }

                                    if (isset($_GET['insufficient_debit'])) {
                                        echo "<div class='alert alert-warning'>Debit unsuccessful! you cannot debit more than what a user has in his/her balance</div>";
                                    }


                                    ?>
                                    <form action="" method="GET">
                                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                                        <label for="">Amount</label>
                                        <input type="number" name="amount" class="form-control mb-2" required>

                                        <label for="">Type</label>
                                        <select name="transaction_type" id="" class="form-control mb-2" required>
                                            <option value="">[Please select]</option>
                                            <option>Credit</option>
                                            <option value="Debit">Debit (Status is 'Completed' instantly!)</option>
                                        </select>

                                        <label for="">Decription</label>
                                        <textarea name="description" id="" class="form-control mb-2" required></textarea>

                                        <label for="">Status</label>
                                        <select name="status" id="" class="form-control mb-2" required>
                                            <option value="">[Please select]</option>
                                            <option>Completed</option>
                                            <option>In Progress</option>
                                        </select>

                                        <label for="">Date</label>
                                        <input type="date" name="date" id="" class="form-control mb-2">


                                        <button class="btn btn-success" name="make_transaction">Update</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>


















                </div>
            </main>
            <?php include 'footer.php'; ?>
        </div>
    </div>
    <script src="../assets/js/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>

    <script>
        var referrals_container_is_open = false;
        $(".view-referrals-btn").click(function() {

            if (referrals_container_is_open) {
                $(".view-referrals-container").slideUp();
                referrals_container_is_open = false;
            } else {
                $(".view-referrals-container").slideDown();
                referrals_container_is_open = true;
            }
        })
    </script>
</body>

</html>