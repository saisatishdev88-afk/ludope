<?php

include('config.php');

$pay_details = mysqli_query($reader_conn, "SELECT * FROM payment WHERE trnsid='" . $_POST['txnid'] . "'");
$user_id = mysqli_fetch_assoc($pay_details)['uid'];
$gst_details = mysqli_query($reader_conn, "SELECT * FROM payment WHERE trnsid='" . $_POST['txnid'] . "'");
$bonus = mysqli_fetch_assoc($gst_details)['bonus'];

$coins_details = mysqli_query($reader_conn, "SELECT * FROM payment WHERE trnsid='" . $_POST['txnid'] . "'");
$closingcoins = mysqli_fetch_assoc($coins_details)['closingcoins'];

mysqli_query($conn, "update payment set status='failed',updatedcoins='" . $closingcoins . "',payment_status='" . $_POST['status'] . "',easepayid='" . $_POST['easepayid'] . "'WHERE trnsid='" . $_POST['txnid'] . "'");
unset($_POST);
header('location:' . $base_url . 'api/payment_failed.php');
?>