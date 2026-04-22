<?php

include 'db_config.php';
//session_start();
//session_unset();
//session_destroy();
unset($_SESSION['uid']);
unset($_SESSION['otp_verified']);
$_SESSION = array();

header('location:index.php');
?>
