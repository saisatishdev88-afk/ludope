<?php

require_once '../admin/db_config.php';
$month_start = date('Y-m-01 00:00:01');
$month_end = date('Y-m-t 23:59:59');
$today_start = date('Y-m-d 00:00:01');
$today_end = date('Y-m-d 23:59:59');
$title = "kycdetails";

$where = $date1 = $date2;
$user_status = $_GET['status'] == '' ? 'pending' : $_GET['status'];
if ($_GET['date1'] != '' && $_GET['date2'] != '' && $_GET['status'] != '') {
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $diff = abs(strtotime($date2) - strtotime($date1));
    $days_difference = floor($diff / (60 * 60 * 24));

    $where = "CAST(kyc.datetime AS DATE) BETWEEN '$date1' AND '$date2' and (status='$user_status')";
} else if ($_GET['date1'] != '' && $_GET['date2'] != '') {
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $diff = abs(strtotime($date2) - strtotime($date1));
    $days_difference = floor($diff / (60 * 60 * 24));

    $where = "CAST(kyc.datetime AS DATE) BETWEEN '$date1' AND '$date2'";
} else {

    $where .= "(status='$user_status')";
}



$touserinfo = mysqli_query($reader_conn, "SELECT * from kyc where $where order by kid DESC");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $title . '.csv');
$output = fopen("php://output", "w");
fputcsv($output, array("Sl No.", "User", "Name", "Pan no", "Aadhar no", "Date", "Status"));
$i = 1;
while ($user = mysqli_fetch_assoc($touserinfo)) {
    $userid = $user['user_id'];
    $pid = $user['pid'];
    $uinfo = mysqli_query($reader_conn, "SELECT * FROM users WHERE id='" . $userid . "'");
    $userinfo = mysqli_fetch_assoc($uinfo);

    $row["Sl No."] = $i++;
    $row["User"] = $userinfo['name'] . '-' . $userinfo['mobile'];
    $row["Name"] = $user['name'];
    $row["Pan no"] = $user['panno'];
    $row["Aadhar no"] = $user['aadhaar'];
    $row["Date"] = $user['datetime'];
    $row["Status"] = $user['status'];
    fputcsv($output, $row);
}
fclose($output);
?>
