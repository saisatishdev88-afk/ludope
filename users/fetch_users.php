<?php

include('../admin/db_config.php');

$search = $_GET['q'];
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$sql = "SELECT id, name, email, mobile, coins, winning_amount, bonus
        FROM users
        WHERE name LIKE '%$search%'
           OR email LIKE '%$search%'
           OR mobile LIKE '%$search%'
        LIMIT $limit OFFSET $offset";

$result = mysqli_query($conn, $sql);
$items = [];

while ($row = mysqli_fetch_assoc($result)) {
    $items[] = [
        'id' => $row['id'],
        'text' => $row['name'] . ' - ' . $row['email'] . ' - ' . $row['mobile'] . ' (A: ' . $row['coins'] . ', B: ' . $row['winning_amount'] . ', C: ' . $row['bonus'] . ')'
    ];
}

// Total count for pagination
$total_count_query = "SELECT COUNT(*) as total_count FROM users
                      WHERE name LIKE '%$search%'
                         OR email LIKE '%$search%'
                         OR mobile LIKE '%$search%'";
$total_count_result = mysqli_query($conn, $total_count_query);
$total_count_row = mysqli_fetch_assoc($total_count_result);
$total_count = $total_count_row['total_count'];

echo json_encode([
    'items' => $items,
    'total_count' => $total_count
]);
?>

