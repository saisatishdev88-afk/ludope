<?php

require_once 'config.php'; // Include your database configuration file

$limit = 20;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start_from = ($page - 1) * $limit;

// Initialize the where clause
$where = 'WHERE gb.userid != 0';
if (isset($_GET['date1']) && isset($_GET['date2']) && $_GET['date1'] != '' && $_GET['date2'] != '') {
    $date1 = $_GET['date1'];
    $date2 = $_GET['date2'];
    $where .= " AND CAST(gb.gtime AS DATE) BETWEEN '$date1' AND '$date2'";
}

if (isset($_GET['gameid']) && $_GET['gameid'] != '') {
    $gameid = $_GET['gameid'];
    $where .= " AND gb.gameid='$gameid'";
}

if (isset($_GET['user_search']) && $_GET['user_search'] != '') {
    $user_search = $_GET['user_search'];
    $s = "SELECT GROUP_CONCAT(id,',') FROM users WHERE name LIKE '%$user_search%' OR mobile LIKE '%$user_search%' OR email LIKE '%$user_search%'";
    $where .= " AND FIND_IN_SET(gb.userid, ($s))";
}

$status = isset($_GET['status']) ? $_GET['status'] : 'completed';
$where .= " AND gb.status = '$status'";

$query = "SELECT gb.gameid, MAX(gb.gtime) AS gtime, MAX(gb.id) AS id, MAX(gb.game_type) AS game_type, MAX(gb.tabletype) AS tabletype, MAX(gb.gamecomplete) AS gamecomplete, MAX(gb.status) AS status, MAX(u.name) AS name, MAX(u.mobile) AS mobile
          FROM gamebet gb
          LEFT JOIN users u ON gb.userid = u.id
          $where
          GROUP BY gb.gameid
          ORDER BY MAX(gb.id) DESC
          LIMIT $start_from, $limit";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

$total_query = "SELECT COUNT(DISTINCT gb.gameid) AS total FROM gamebet gb LEFT JOIN users u ON gb.userid = u.id $where";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_records = $total_row['total'];
$total_pages = ceil($total_records / $limit);

$response = [
    'data' => $data,
    'total_pages' => $total_pages,
    'current_page' => $page
];

echo json_encode($response);
