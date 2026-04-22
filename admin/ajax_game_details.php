<?php

include('db_config.php');

$limit = 20;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$start_from = ($page - 1) * $limit;

$where = " WHERE 1=1 ";
$date1 = $_GET['date1'] ?? '';
$date2 = $_GET['date2'] ?? '';
$gameid = $_GET['gameid'] ?? '';
$user_search = $_GET['user_search'] ?? '';
$status = $_GET['status'] ?? 'completed';

if ($date1 && $date2) {
    $where .= " AND CAST(gb.gtime AS DATE) BETWEEN '$date1' AND '$date2' ";
} elseif ($date1) {
    $where .= " AND CAST(gb.gtime AS DATE) = '$date1' ";
} elseif ($date2) {
    $where .= " AND CAST(gb.gtime AS DATE) = '$date2' ";
}

if ($gameid) {
    $where .= " AND gameid='$gameid' ";
}

if ($user_search) {
    $s = "SELECT GROUP_CONCAT(id,',') FROM users WHERE name LIKE '%$user_search%' OR mobile LIKE '%$user_search%' OR email LIKE '%$user_search%'";
    $where .= " AND find_in_set(gb.userid, ($s))";
}

$where .= " AND gb.status = '$status' ";

$query = "SELECT gb.gameid, MAX(gb.gtime) AS gtime, MAX(gb.id) AS id, MAX(gb.game_type) AS game_type,
            MAX(gb.tabletype) AS tabletype, MAX(gb.gamecomplete) AS gamecomplete, MAX(gb.status) AS status,
            MAX(u.name) AS name, MAX(u.mobile) AS mobile
          FROM gamebet gb
          LEFT JOIN users u ON gb.userid = u.id
          $where AND gb.userid != 0
          GROUP BY gb.gameid
          ORDER BY MAX(gb.id) DESC
          LIMIT $start_from, $limit";

$result = mysqli_query($conn, $query);

$table = '<table class="table table-bordered table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Participants</th>
                    <th>Amount</th>
                    <th>Game Start time</th>
                    <th>Game Completed</th>
                    <th>Table</th>
                    <th>Game Id</th>';
if ($status == 'completed') {
    $table .= '<th>Result</th>
               <th>Commission</th>
               <th>Winning amount</th>';
}
$table .= '</tr></thead><tbody>';

$k = 1;
while ($row = mysqli_fetch_assoc($result)) {
    $gid = $row['gameid'];
    $table .= '<tr>
                <td>' . $k++ . '</td>
                <td>';
    $participants_query = mysqli_query($conn, "SELECT u.name, u.mobile, gb.amount FROM gamebet gb
                                               INNER JOIN users u ON gb.userid = u.id
                                               WHERE gb.gameid = '$gid' AND gb.userid != 0");
    while ($participant = mysqli_fetch_assoc($participants_query)) {
        $table .= $participant['name'] . '-' . $participant['mobile'] . '<br>';
    }
    $table .= '</td><td>';
    mysqli_data_seek($participants_query, 0); // Reset pointer to the beginning
    while ($participant = mysqli_fetch_assoc($participants_query)) {
        $table .= $participant['amount'] . '<br>';
    }
    $table .= '</td><td>' . date("d M Y h:i:s A", strtotime($row['gtime'])) . '</td>
                <td>' . (($row['status'] == 'completed') ? date("d M Y h:i:s A", strtotime($row['gamecomplete'])) : "----") . '</td>
                <td>' . $row['game_type'] . (($row['tabletype'] == '12' || $row['tabletype'] == '22') ? ' - 2 Player' : ' - 4 Player') . '</td>
                <td>' . $row['gameid'] . '</td>';
    if ($status == 'completed') {
        $table .= '<td>';
        $winners_query = mysqli_query($conn, "SELECT u.name FROM gamebet gb
                                              INNER JOIN users u ON gb.userid = u.id
                                              WHERE gb.gameid = '$gid' AND gb.userid != 0 AND gb.losewin = 'winner'
                                              ORDER BY gb.wng_amount DESC");
        while ($winner = mysqli_fetch_assoc($winners_query)) {
            $table .= $winner['name'] . "<br>";
        }
        $table .= '</td><td>';
        $commission_query = mysqli_query($conn, "SELECT SUM(commission_amount) AS total_commission
                                                 FROM gamebet WHERE gameid = '$gid' AND userid != 0
                                                 AND losewin = 'winner' AND commission_amount > 0");
        $commission_row = mysqli_fetch_assoc($commission_query);
        $table .= ($commission_row['total_commission']) ? $commission_row['total_commission'] : "0";
        $table .= '</td><td>';
        $winnings_query = mysqli_query($conn, "SELECT wng_amount FROM gamebet
                                               WHERE gameid = '$gid' AND userid != 0
                                               AND losewin = 'winner' ORDER BY wng_amount DESC");
        while ($winnings_row = mysqli_fetch_assoc($winnings_query)) {
            $table .= $winnings_row['wng_amount'] . "<br>";
        }
        $table .= '</td>';
    }
    $table .= '</tr>';
}
$table .= '</tbody></table>';

// Pagination
$pagination = '';
$rs_result = mysqli_query($conn, "SELECT gb.gameid, MAX(gb.gtime) AS gtime, MAX(gb.id) AS id, MAX(gb.game_type) AS game_type,
                                  MAX(gb.gamecomplete) AS gamecomplete, MAX(gb.status) AS status, MAX(u.name) AS name
                                  FROM gamebet gb
                                  LEFT JOIN users u ON gb.userid = u.id
                                  $where AND gb.userid != 0
                                  GROUP BY gb.gameid");

$total_records = mysqli_num_rows($rs_result);
$total_pages = ceil($total_records / $limit);

if ($page > 1) {
    $pagination .= '<li><a href="#" data-page="' . ($page - 1) . '">Previous</a></li>';
}

$range = 3;
$start = max(1, $page - $range);
$end = min($total_pages, $page + $range);

for ($i = $start; $i <= $end; $i++) {
    $pagination .= '<li' . (($i == $page) ? ' class="active"' : '') . '><a href="#" data-page="' . $i . '">' . $i . '</a></li>';
}

if ($page < $total_pages) {
    $pagination .= '<li><a href="#" data-page="' . ($page + 1) . '">Next</a></li>';
}

echo json_encode(['table' => $table, 'pagination' => $pagination]);
?>

