<?php

require_once 'db_config.php';

$ip = $_SERVER['REMOTE_ADDR'];
$date = date('d-m-Y h:i:s');

$sql = mysqli_query($reader_conn, "SELECT * FROM ipcheck WHERE ip_address='" . $ip . "'");

$user = mysqli_num_rows($sql);
if ($user > 0) {
    $flashdata = array('type' => 'success', 'message' => 'Now you have right to access admin panel');
    $_SESSION['flashdata'] = $flashdata;
    header("Location: index.php");
} else {
    mysqli_query($conn, "INSERT INTO `ipcheck` (`ip_address`,`created_date`) VALUES ('$ip','$date')");
    $pp = mysqli_insert_id();
    $flashdata = array('type' => 'success', 'message' => 'Now you have right to access admin panel');
    $_SESSION['flashdata'] = $flashdata;
    header("Location: index.php");
}
?>
