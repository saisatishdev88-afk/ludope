<?php

include('config.php');
$userid = $_POST['userid'];
$amount = $_POST['amount'];
$getaway = $_POST['getaway'];
//$payment_request_mode = $_POST['payment_request_mode'];

if ($constants['minimium_withdraw'] != '') {
    $minimium_withdraw = $constants['minimium_withdraw'];
} else {
    $minimium_withdraw = 1000;
}
if ($constants['maximum_withdraw'] != '') {
    $maximum_withdraw = $constants['maximum_withdraw'];
} else {
    $maximum_withdraw = 3000;
}
if ($amount < $minimium_withdraw) {
    $rows['success'] = 0;
    $rows['message'] = "Minimum withdrawal limit is Rs/-" . $minimium_withdraw;
    echo (json_encode($rows));
    exit;
}
if ($amount > $maximum_withdraw) {
    $rows['success'] = 0;
    $rows['message'] = "Maximum withdrawal limit is Rs/-" . $maximum_withdraw;
    echo (json_encode($rows));
    exit;
}
if ($userid != '') {

    $ordersid = mysqli_query($reader_conn, "SELECT * FROM payment WHERE trnstype='withdrawal'");
    $order_id = mysqli_num_rows($ordersid);
    $trnsid = 'ORDER' . $order_id;

    $orderid_exist = mysqli_query($reader_conn, "SELECT * FROM payment WHERE trnsid='" . $trnsid . "'");
    $order_exist = mysqli_num_rows($orderid_exist);

    if ($order_exist > 0) {
        // If order already exists, generate a new taxid
        $trnsid = 'ORDER' . $trnsid + 1;
    }


//    print_r("SELECT * FROM payment WHERE trnstype='withdrawal'");
//    die;
//    function generateRandomString($length = 8) {
//        $characters = '0123456789';
//        $charactersLength = strlen($characters);
//        $randomString = '';
//        for ($i = 0; $i < $length; $i++) {
//            $randomString .= $characters[rand(0, $charactersLength - 1)];
//        }
//        return $randomString;
//    }

    $orderid = $trnsid;

    $sql = mysqli_query($reader_conn, "SELECT * FROM users WHERE id='" . $userid . "'");

    while ($row = mysqli_fetch_assoc($sql)) {

        $trnsid = '0';
        $status = 'In Process';
        $trnstype = 'withdrawal';
        $coins = $row['coins'];
        $winning_amount = $row['winning_amount'];

        if ($amount < $winning_amount) {
//            $newcoins = $row['coins'] - $amount;
            $new_winning_amount = $row['winning_amount'] - $amount;
        } else {
            $rows['success'] = 0;
            $rows['message'] = "Your withdraw request failed,Your winning amount is less";
            echo (json_encode($rows));
            die;
        }//echo $rows['message'];echo "shaik";die;
//        coins='" . $newcoins . "',



        $kycsql = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE user_id='" . $userid . "' and status='Approved'");
        $count1 = mysqli_num_rows($kycsql);

        $banksql = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE user_id='" . $userid . "' and bank_approve='Approved'");
        $count2 = mysqli_num_rows($banksql);
        if ($count1 == 0) {
            $rows['success'] = 0;
            $rows['message'] = "KYC Not Approved.";
        } else if ($count2 == 0) {
            $rows['success'] = 0;
            $rows['message'] = "Bank or UPI not approved.";
        } else {
            $insertquery = mysqli_query($conn, "update users set winning_amount='" . $new_winning_amount . "' WHERE id='" . $userid . "'");

            $sqlr = "INSERT INTO `payment` (`pid`, `uid`, `orderid`, `trnsid`, `status`, `trnstype`, `amount`, `getway`, `datetime`) VALUES (NULL, '" . $userid . "','" . $orderid . "','" . $trnsid . "', '" . $status . "','" . $trnstype . "','" . $amount . "','" . $getaway . "', '" . $current_timestamp . "')";
            $result = mysqli_query($conn, $sqlr);

            $rows['success'] = 1;
            $rows['message'] = "We have received withdraw request successfully";
//        $rows['coins'] = $newcoins;
            $rows['coins'] = $new_winning_amount;
        }



//        $bsql = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE user_id='" . $userid . "' and status='Approved' and bank_approve='Approved'");
//        $count = mysqli_num_rows($bsql);
//        if ($count > 0) {
//            $insertquery = mysqli_query($conn, "update users set winning_amount='" . $new_winning_amount . "' WHERE id='" . $userid . "'");
//
//            $sqlr = "INSERT INTO `payment` (`pid`, `uid`, `orderid`, `trnsid`, `status`, `trnstype`, `amount`, `getway`, `datetime`) VALUES (NULL, '" . $userid . "','" . $orderid . "','" . $trnsid . "', '" . $status . "','" . $trnstype . "','" . $amount . "','" . $getaway . "', '" . $current_timestamp . "')";
//            $result = mysqli_query($conn, $sqlr);
//
//            $rows['success'] = 1;
//            $rows['message'] = "We have received withdraw request successfully";
////        $rows['coins'] = $newcoins;
//            $rows['coins'] = $new_winning_amount;
//        } else {
//            $kycsql = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE user_id='" . $userid . "' and status='Approved'");
//            $count1 = mysqli_num_rows($kycsql);
//            if ($count1 == 0) {
//                $rows['success'] = 0;
//                $rows['message'] = "KYC Not Approved";
//            }
//            $banksql = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE user_id='" . $userid . "' and bank_approve='Approved'");
//            $count2 = mysqli_num_rows($banksql);
//            if ($count2 == 0) {
//                $rows['success'] = 0;
//                $rows['message'] = "Bank or UPI not approved.";
//            }
//        }
    }
} else {

    $rows['success'] = 0;
    $rows['message'] = "Something went wrong";
}


echo (json_encode($rows));
?>