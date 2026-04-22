<?php

include("config.php");

$app_link = mysqli_query($reader_conn, "SELECT * from constants where id = '1'");

$count = mysqli_num_rows($app_link);
$app_url = mysqli_fetch_assoc($app_link)['base_url'];

if ($count > 0) {

    $rows['success'] = 1;
    $rows['message'] = $app_url;
} else {
    $rows['success'] = 0;
    $rows['message'] = "Something went wrong.";
}
echo (json_encode($rows));
?>