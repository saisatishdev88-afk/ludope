<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

include('config.php');
$amount = $_POST['amount'];
$user_id = $_POST['userid'];
$created_at = time();

//$sum_count_query = "SELECT * FROM waiting_users WHERE amount = '$amount'";
//$sum_count_result = mysqli_query($reader_conn, $sum_count_query);
//$sum_count_row = mysqli_fetch_assoc($sum_count_result);
//
//$total_wait_users = $sum_count_row['users_count'] - 1;
//
//$saved_time = $sum_count_row['created_at']; // Replace with your actual saved time
//$current_time = time();
//
//// Calculate the time difference in seconds
//$time_difference = $current_time - $saved_time;
//
//if ($time_difference >= 60) {
//    // Logic to decrease count for all amounts in 'waiting_users' table
//    $decrementQuery = "UPDATE waiting_users SET users_count = '" . $total_wait_users . "',created_at= '" . $created_at . "' WHERE amount='" . $amount . "'";
//    $decrementResult = mysqli_query($conn, $decrementQuery);
//
//    if (!$decrementResult) {
//        echo json_encode(['success' => 0, 'message' => "Failed to decrease counts: " . mysqli_error($conn)]);
//        exit;
//    }
//}
//
////if ($currentTime % 3600 === 0) {
////
////    // Logic to decrease count for all amounts in 'waiting_users' table
////    $decrementQuery = "UPDATE waiting_users SET users_count = '" . $total_wait_users . "' WHERE amount='" . $amount . "'";
////    $decrementResult = mysqli_query($conn, $decrementQuery);
////    if (!$decrementResult) {
////        echo json_encode(['success' => 0, 'message' => "Failed to decrease counts: " . mysqli_error($conn)]);
////        exit;
////    }
////}
//
//
//
//
//$total_count_query = "SELECT * FROM waiting_users WHERE amount = '$amount'";
//$total_count_result = mysqli_query($reader_conn, $total_count_query);
//
//if (!$total_count_result) {
//    $rows['success'] = 0;
//    $rows['message'] = "Failed to execute total count query: " . mysqli_error($reader_conn);
//    echo json_encode($rows);
//    exit;
//}
//
//$total_count_row = mysqli_fetch_assoc($total_count_result);
//
//if ($total_count_row) {
//    $waiting_cnt = $total_count_row['users_count'] + 1;
//
//    $insertquery = mysqli_query($conn, "UPDATE waiting_users SET users_count = '" . $waiting_cnt . "',created_at = '" . $created_at . "' WHERE amount='" . $amount . "'");
//
//    if ($insertquery) {
//        $rows['success'] = 1;
//        $rows['message'] = "Success";
//        $rows['data'] = ['amount' => $amount];
//    } else {
//        $rows['success'] = 0;
//        $rows['message'] = "Failed to update waiting_users: " . mysqli_error($conn);
//    }
//} else {
//    $rows['success'] = 0;
//    $rows['message'] = "No matching amount found in waiting_users.";
//}

$insertquery = mysqli_query($conn, "UPDATE users SET playing_bet = '" . $amount . "',waiting_status='yes',waiting_time = '" . $created_at . "' WHERE id='" . $user_id . "'");

if ($insertquery) {
    $rows['success'] = 1;
    $rows['message'] = "Success";
    $rows['data'] = ['amount' => $amount];
} else {
    $rows['success'] = 0;
    $rows['message'] = "Failed to update waiting_users: " . mysqli_error($conn);
}
echo json_encode($rows);
?>