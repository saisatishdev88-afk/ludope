<?php

include('config.php');
$current_version = $_REQUEST['current_version'];
$app_link = mysqli_query($reader_conn, "SELECT * from constants where id = '1'");

$count = mysqli_num_rows($app_link);
$app_url = mysqli_fetch_assoc($app_link)['base_url'];
if (!empty($current_version)) {

    if ($current_version < $constants['current_version']) {

        $rows['success'] = 0;
        $rows['message'] = "Latest Version Available, please update your app";
        $rows['data'] = $app_url;
        $rows['environment'] = $env_msg;
    } else {
        $rows['success'] = 1;
        $rows['message'] = "You are using latest version";
        $rows['data'] = $app_url;
        $rows['environment'] = $env_msg;
    }
} else {
    $rows['success'] = 0;
    $rows['message'] = "Send Current Version";
}

echo (json_encode($rows));
