<?php
session_start();

include '../classes/database.class.php';
include '../classes/admin.class.php';
include '../classes/users.class.php';

if (!isset($_SESSION['admin_id'])) {
    $admin->goTo("login", "invalid_user");
}

$admin_id = $_SESSION['admin_id'];


if (isset($_GET['delete_user'])) {

    $user_id = $_GET['user_id'];

    $db->setQuery("DELETE FROM users WHERE user_id='$user_id';");
    $db->setQuery("DELETE FROM deposits WHERE user_id='$user_id';");
    $db->setQuery("DELETE FROM wire_transfers WHERE user_id='$user_id';");
    $db->setQuery("DELETE FROM domestic_transfers WHERE user_id='$user_id';");
    $db->setQuery("DELETE FROM credit_debit_transactions WHERE user_id='$user_id';");
    $db->setQuery("DELETE FROM loans WHERE user_id='$user_id';");
    $db->setQuery("DELETE FROM notifications WHERE user_id='$user_id';");
    $db->setQuery("DELETE FROM withdrawals WHERE user_id='$user_id';");
    $db->setQuery("DELETE FROM referrals WHERE referrer_id='$user_id';");
    $db->setQuery("DELETE FROM referrals WHERE referred_id='$user_id';");

    $admin->goTo("./", "user_deleted");
}


// if (isset($_GET['freeze_user'])) {

//     $user_id = $_GET['user_id'];

//     $user->setDetail($user_id, "status", "Frozen");

//     $admin->goTo("./", "user_freezed");
// }

// if (isset($_GET['unfreeze_user'])) {

//     $user_id = $_GET['user_id'];

//     $user->setDetail($user_id, "status", "Active");

//     $admin->goTo("./", "user_unfrozen");
// }

if (isset($_GET['block_user'])) {

    $user_id = $_GET['user_id'];

    $user->setDetail($user_id, "status", "Blocked");

    $admin->goTo("./", "user_blocked");
}

if (isset($_GET['unblock_user'])) {

    $user_id = $_GET['user_id'];

    $user->setDetail($user_id, "status", "Active");

    $admin->goTo("./", "user_unblocked");
}

if (isset($_GET['freeze_domestic_transfers'])) {

    $user_id = $_GET['user_id'];

    $user->setDetail($user_id, "freeze_domestic_transfers", "Yes");

    $admin->goTo("./", "transfer_frozen");
}

if (isset($_GET['unfreeze_domestic_transfers'])) {

    $user_id = $_GET['user_id'];

    $user->setDetail($user_id, "freeze_domestic_transfers", "No");

    $admin->goTo("./", "transfer_unfrozen");
}


if (isset($_GET['freeze_wire_transfers'])) {

    $user_id = $_GET['user_id'];

    $user->setDetail($user_id, "freeze_wire_transfers", "Yes");

    $admin->goTo("./", "transfer_frozen");
}

if (isset($_GET['unfreeze_wire_transfers'])) {

    $user_id = $_GET['user_id'];

    $user->setDetail($user_id, "freeze_wire_transfers", "No");

    $admin->goTo("./", "transfer_unfrozen");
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
    <!-- <link rel="stylesheet" href="../assets/datatables/datatables.min.css"> -->
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    <link href="../assets/css/admin.css" rel="stylesheet" />
</head>

<body class="sb-nav-fixed">
    <?php include 'header.php'; ?>
    <div id="layoutSidenav">
        <?php include 'sidebar.php'; ?>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">

                    <br />
                    <!-- <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-primary text-white mb-4">
                                <div class="card-body">
                                    Total Deposits <br />
                                    <span>$</span>
                                </div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-warning text-white mb-4">
                                <div class="card-body">
                                    Total Withdrawals <br />
                                    <span>$</span>
                                </div>
                                <div class="card-footer d-flex align-items-center justify-content-between">
                                    <a class="small text-white stretched-link" href="#">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>

                    </div> -->

                    <?php
                    if (isset($_GET['user_created'])) {
                        echo "<div class='alert alert-success'>User successfully created!</div>";
                    }

                    if (isset($_GET['user_edited'])) {
                        echo "<div class='alert alert-success'>User successfully edited!</div>";
                    }
                    ?>
                    <a href="../signup/?admin" class="btn btn-primary mb-2">Create User</a>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i> USER MANAGEMENT
                        </div>
                        <div class="card-body" style="overflow-x:auto !important;">
                            <?php
                            if (isset($_GET['user_deleted'])) {
                                echo "<div class='alert alert-success'>User Deleted!</div>";
                            }

                            // if (isset($_GET['user_freezed'])) {
                            //     echo "<div class='alert alert-success'>User freezed successfully!</div>";
                            // }

                            // if (isset($_GET['user_unfrozen'])) {
                            //     echo "<div class='alert alert-success'>User Unfrozen successfully!</div>";
                            // }

                            if (isset($_GET['user_blocked'])) {
                                echo "<div class='alert alert-success'>User blocked successfully!</div>";
                            }

                            if (isset($_GET['user_unblocked'])) {
                                echo "<div class='alert alert-success'>User Unblocked successfully!</div>";
                            }

                            if (isset($_GET['transfer_frozen'])) {
                                echo "<div class='alert alert-success'>Transfer frozen successfully!</div>";
                            }

                            if (isset($_GET['transfer_unfrozen'])) {
                                echo "<div class='alert alert-success'>Transfer unfrozen successfully!</div>";
                            }

                            ?>
                            <table id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Account ID</th>
                                        <th>Name</th>
                                        <th>Password</th>
                                        <th>Pin</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>User ID</th>
                                        <th>Name</th>
                                        <th>Password</th>
                                        <th>Pin</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    <?php
                                    $result = $db->setQuery("SELECT * FROM users ORDER BY id DESC;");
                                    $numrows = mysqli_num_rows($result);
                                    if ($numrows != 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                            <tr>
                                                <td><?php echo $row['account_number']; ?></td>
                                                <td>
                                                    <?php echo $row['firstname'] . " " . $row['lastname']; ?><br />
                                                    <span><b><?php echo $row['email']; ?></b></span>
                                                </td>
                                                <td><?php echo $row['password']; ?></td>
                                                <td><?php echo $row['pin']; ?></td>
                                                <td><?php echo $row['status']; ?></td>
                                                <td>
                                                    <a href="manage-user?user_id=<?php echo $row['user_id']; ?>" class="btn btn-primary">Manage</a>



                                                </td>
                                                <td>
                                                    <?php
                                                    if ($row['status'] == "Blocked") {
                                                        echo "<a onclick='unblockUser(this)' user_id='" . $row['user_id'] . "' class='btn btn-success'>Unblock?</a>";
                                                    } else {
                                                        echo "<a onclick='blockUser(this)' user_id='" . $row['user_id'] . "' class='btn btn-warning'>Block?</a>";
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if ($row['freeze_domestic_transfers'] == "No") {
                                                        echo "<a onclick='freezeDomesticTransfers(this)' user_id='" . $row['user_id'] . "' class='btn btn-warning' style='text-wrap:nowrap;'>freeze Domestic Tranfer?</a>";
                                                    } else if ($row['freeze_domestic_transfers'] == "Yes") {
                                                        echo "<a onclick='unfreezeDomesticTransfers(this)' user_id='" . $row['user_id'] . "' class='btn btn-success' style='text-wrap:nowrap;'>Release Domestic Transfer?</a>";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    if ($row['freeze_wire_transfers'] == "No") {
                                                        echo "<a onclick='freezeWireTransfers(this)' user_id='" . $row['user_id'] . "' class='btn btn-warning' style='text-wrap:nowrap;'>freeze Wire Tranfer?</a>";
                                                    } else if ($row['freeze_wire_transfers'] == "Yes") {
                                                        echo "<a onclick='unfreezeWireTransfers(this)' user_id='" . $row['user_id'] . "' class='btn btn-success' style='text-wrap:nowrap;'>Release Wire Transfer?</a>";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a onclick="deleteUser(this)" user_id="<?php echo $row['user_id']; ?>" class="btn btn-danger delete-user-btn">Delete</a>
                                                </td>

                                            </tr>

                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td style='border:none;'><i>No data available</i></td></tr>";
                                    }
                                    ?>

                                </tbody>
                            </table>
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
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
    <!-- <script src="../assets/DataTables/datatables.min.js"></script> -->

    <script>
        /*$(document).ready(function() {
            // $('table').dataTable();

            $(".delete-user-btn").click(function() {

                var user_id = $(this).attr("user_id");
                if (confirm("You are about to delete this user.. Do you wish to continue?")) {
                    window.location.href = `./?delete_user&user_id=${user_id}`;
                }
            })
        })*/

        function blockUser(user) {
            var user_id = user.getAttribute("user_id");
            if (confirm("You are about to block this user.. Do you wish to continue?")) {
                window.location.href = `./?block_user&user_id=${user_id}`;
            }
        }

        function unblockUser(user) {
            var user_id = user.getAttribute("user_id");
            if (confirm("You are about to unblock this user.. Do you wish to continue?")) {
                window.location.href = `./?unblock_user&user_id=${user_id}`;
            }
        }

        function freezeDomesticTransfers(user) {
            var user_id = user.getAttribute("user_id");
            if (confirm("You are about to freeze domestic transfers for this user.. Do you wish to continue?")) {
                window.location.href = `./?freeze_domestic_transfers&user_id=${user_id}`;
            }
        }

        function unfreezeDomesticTransfers(user) {
            var user_id = user.getAttribute("user_id");
            if (confirm("You are about to unfreeze domestic transfers for this user.. Do you wish to continue?")) {
                window.location.href = `./?unfreeze_domestic_transfers&user_id=${user_id}`;
            }
        }

        function freezeWireTransfers(user) {
            var user_id = user.getAttribute("user_id");
            if (confirm("You are about to freeze wire transfers for this user.. Do you wish to continue?")) {
                window.location.href = `./?freeze_wire_transfers&user_id=${user_id}`;
            }
        }

        function unfreezeWireTransfers(user) {
            var user_id = user.getAttribute("user_id");
            if (confirm("You are about to unfreeze wire transfers for this user.. Do you wish to continue?")) {
                window.location.href = `./?unfreeze_wire_transfers&user_id=${user_id}`;
            }
        }

        function deleteUser(user) {
            var user_id = user.getAttribute("user_id");
            if (confirm("You are about to delete this user.. Do you wish to continue?")) {
                window.location.href = `./?delete_user&user_id=${user_id}`;
            }
        }

        /*  function freezeUser(user) {
              var user_id = user.getAttribute("user_id");
              if (confirm("You are about to freeze this user.. Do you wish to continue?")) {
                  window.location.href = `./?freeze_user&user_id=${user_id}`;
              }
          }

          function unfreezeUser(user) {
              var user_id = user.getAttribute("user_id");
              if (confirm("You are about to unfreeze this user.. Do you wish to continue?")) {
                  window.location.href = `./?unfreeze_user&user_id=${user_id}`;
              }
          } */
    </script>
</body>

</html>