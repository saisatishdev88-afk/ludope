<?php

include('config.php');
$user_id = $_POST['user_id'];

if (empty($user_id)) {
    $rows['success'] = 0;
    $rows['message'] = "Something went wrong.";
} else {

//    $status = mysqli_query($reader_conn, "SELECT * from users where userid='" . $user_id . "'");
//    $login_status = mysqli_fetch_assoc($status)['loggedin'];
    //$update = mysqli_query($conn, "update users set `device_id`='',`loggedin`='no' WHERE id='" . $user_id . "'");
    $created_at = date('Y-m-d H:i:s');
    $update = mysqli_query($conn, "update users set `logout`='NO',`logout_request`='pending' WHERE id='" . $user_id . "'");
//    $sqlr = "INSERT INTO `logout_requests` (`user_id`, `mobile`, `status`,`created_at`) VALUES ('" . $user_id . "', '0', 'pending', '" . $created_at . "')";
    $result = mysqli_query($conn, $sqlr);

    $rows['success'] = 1;
    $rows['message'] = "Logout request sent successfully.";
}
echo (json_encode($rows));
?>











