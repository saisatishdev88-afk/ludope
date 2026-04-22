<?php

include('db_config.php');
$session = session_start();

$admin = $_GET['db_type'];

if ($admin == 'live') {

    $_SESSION['db_type'] = 'live';
    header("Location: https://dev.ludokins.com/admin/dashboard.php");
}
if ($admin == 'test') {

    $_SESSION['db_type'] = 'test';
    header("Location: https://dev.ludokins.com/admin/dashboard.php");
}
?>
