<?php

require_once '../admin/db_config.php';
ob_start();
$mobile = $_POST['mobile'];
$otp = $_POST['otp'];

if ($otp != '') {

    $sql = mysqli_query($reader_conn, "SELECT * FROM sub_admins WHERE mobile='" . $mobile . "'");

    $user = mysqli_fetch_assoc($sql);
    if ($user['otp'] == $otp) {
        $_SESSION['otp_verified'] = 'yes';
        echo 'true';
    } else {
        echo 'false';
    }
}
?>