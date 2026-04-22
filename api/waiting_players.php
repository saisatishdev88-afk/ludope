<?php

include('config.php');

$currentTime = time();
$thresholdTime = $currentTime - 60;

$amounts = [20, 50, 120, 180, 500, 1000, 2000, 5000, 8000, 10000, 12000, 15000, 20000, 25000]; // Array of amounts to check
$rows = ['data' => []]; // Initialize with empty 'amounts' key
// Initialize the amounts array with zero counts
foreach ($amounts as $amount) {
    $rows['data'][] = ['amount' => $amount, 'users_count' => 0];
}

// Create an associative array for quick lookup
$amountsIndex = array_column($rows['data'], null, 'amount');

$query = "SELECT playing_bet, COUNT(*) AS users_count FROM users WHERE waiting_time >= $thresholdTime AND waiting_status='yes' AND playing_bet IN (" . implode(',', $amounts) . ") GROUP BY playing_bet";

$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        if (isset($amountsIndex[$row['playing_bet']])) {
            $amountsIndex[$row['playing_bet']]['users_count'] = $row['users_count'];
        }
    }
    $rows['success'] = 1;
    $rows['message'] = "Waiting players count successfully retrieved.";
} else {
    $rows['success'] = 0;
    $rows['message'] = "Failed to retrieve data: " . mysqli_error($conn);
}

// Re-index the amounts array to maintain the correct format
$rows['data'] = array_values($amountsIndex);

echo json_encode($rows);
?>
