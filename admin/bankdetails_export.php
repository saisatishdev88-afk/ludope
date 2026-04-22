<?php

require_once 'config.php';
$month_start = date('Y-m-01 00:00:01');
$month_end = date('Y-m-t 23:59:59');
$today_start = date('Y-m-d 00:00:01');
$today_end = date('Y-m-d 23:59:59');
$title = "bankdetails";

$where = $date1 = $date2;
$user_status = $_GET['bank_approve'] == '' ? 'pending' : $_GET['bank_approve'];
if ($_GET['date1'] != '' && $_GET['date2'] != '' && $_GET['status'] != '') {
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $diff = abs(strtotime($date2) - strtotime($date1));
    $days_difference = floor($diff / (60 * 60 * 24));

    $where = "CAST(kyc.datetime AS DATE) BETWEEN '$date1' AND '$date2' and (bank_approve='$user_status')";
} else if ($_GET['date1'] != '' && $_GET['date2'] != '') {
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $diff = abs(strtotime($date2) - strtotime($date1));
    $days_difference = floor($diff / (60 * 60 * 24));

    $where = "CAST(kyc.datetime AS DATE) BETWEEN '$date1' AND '$date2'";
} else {

    $where .= "(bank_approve='$user_status')";
}



$touserinfo = mysqli_query($reader_conn, "SELECT * from kyc where $where and is_bank='yes' order by kid DESC");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $title . '.csv');
$output = fopen("php://output", "w");
fputcsv($output, array("Sl No.", "User", "Account holder Name", "Bank Name", "Account", "Ifsc", "Date", "Status"));
$i = 1;
while ($user = mysqli_fetch_assoc($touserinfo)) {
    $userid = $user['user_id'];
    $pid = $user['pid'];
    $uinfo = mysqli_query($reader_conn, "SELECT * FROM users WHERE id='" . $userid . "'");
    $userinfo = mysqli_fetch_assoc($uinfo);

    $row["Sl No."] = $i++;
    $row["User"] = $userinfo['name'] . '-' . $userinfo['mobile'];
    $row["Account holder Nam"] = $user['name'];
    $row["Bank Name"] = $user['bankname'];
    $row["Account"] = $user['account'];
    $row["Ifsc"] = $user['ifsc'];
    $row["Date"] = $user['datetime'];
    $row["Status"] = $user['bank_approve'];
    fputcsv($output, $row);
}
fclose($output);
?>
