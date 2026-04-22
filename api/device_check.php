<?php

include('config.php');
$device_id = $_POST['device_id'];
$mobile = $_POST['mobile'];
if (!empty($device_id)) {


    $sql = mysqli_query($reader_conn, "SELECT * FROM users WHERE mobile='" . $mobile . "'");
    $count = mysqli_num_rows($sql);

    $check_deviceid = mysqli_query($reader_conn, "SELECT * FROM users WHERE device_id='" . $device_id . "'");
    $device_count = mysqli_num_rows($check_deviceid);

    $check_otp = mysqli_query($reader_conn, "SELECT * FROM users WHERE device_id='" . $device_id . "'");
    $otp_count = mysqli_fetch_assoc($check_otp)['otp_verified'];
    if ($device_count > 0) {
        $rows['success'] = 1;
        $rows['message'] = 'Already logged in from another device.';
        echo (json_encode($rows));
        exit;
    } else if ($count > 0) {

        while ($row = mysqli_fetch_assoc($sql)) {



            if ($row['device_id'] != '') {

                if ($row['device_id'] != $device_id) {

                    $rows['status'] = 0;
                    $rows['message'] = 'Already logged in from another device.';
                    echo (json_encode($rows));
                    exit;
                }
            } else {
                $rows['status'] = 1;
                $rows['message'] = 'Success';
                echo (json_encode($rows));
                exit;
            }
        }
    } else {
        $rows['status'] = 1;
        $rows['message'] = 'Success';
        echo (json_encode($rows));
        exit;
    }
    echo (json_encode($rows));
    exit;
}
?>