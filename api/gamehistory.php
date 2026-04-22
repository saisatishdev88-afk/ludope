<?php

include('config.php');

$user_id = $_POST['user_id'];

$sql = mysqli_query($reader_conn, "SELECT gameid, MAX(tid) AS max_id FROM trans WHERE uid='" . $user_id . "' AND ipaddress IS NULL GROUP BY gameid ORDER BY max_id DESC");

$count = mysqli_num_rows($sql);
if ($count > 0) {
    $i = 0;
    while ($row = mysqli_fetch_assoc($sql)) {

        $check_sql_row = mysqli_fetch_array(mysqli_query($reader_conn, "SELECT * FROM trans WHERE uid='" . $user_id . "' AND gameid= '" . $row['gameid'] . "' ORDER BY tid DESC LIMIT 1"));

        $rows['success'] = 1;
        $rows['message'] = "Game History successfully";
        $rows['data'][$i] = $check_sql_row;
        $i++;
    }
} else {
    $rows['success'] = 0;
    $rows['message'] = "user id not matched or empty";
}

echo (json_encode($rows));
?>