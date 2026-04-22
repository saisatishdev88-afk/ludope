<?php

include('config.php');
$user_id = $_POST['user_id'];
$token = $_POST['token'];
/* $insertquery =mysqli_query($conn,"update users set refercode='".$user_id."', token='".$token."' WHERE id='1'");
  $insertquery; */
$sql = mysqli_query($reader_conn, "SELECT * FROM users WHERE id='" . $user_id . "' and status = 1");
//$sql=mysqli_query($reader_conn, "SELECT * FROM users WHERE id='".$user_id."' AND token='".$token."'");
$count = mysqli_num_rows($sql);
if ($count > 0) {
    while ($row = mysqli_fetch_assoc($sql)) {
        $games_won = mysqli_query($reader_conn, "SELECT COALESCE(COUNT(id),0) as total from gamebet where userid = '" . $row['id'] . "' AND losewin = 'winner' ");
        $games_lost = mysqli_query($reader_conn, "SELECT COALESCE(COUNT(id),0) as total from gamebet where userid = '" . $row['id'] . "' AND losewin is NULL AND status = 'completed' ");
        $total_games_won = mysqli_fetch_assoc($games_won)['total'];
        $total_games_lost = mysqli_fetch_assoc($games_lost)['total'];

        //2players and 4player games
        $two_player = mysqli_query($reader_conn, "SELECT * from gamebet where userid='" . $row['id'] . "' AND tabletype= '12' AND losewin= 'winner' ORDER BY id DESC");
        $two_won = mysqli_num_rows($two_player);

        $four_player = mysqli_query($reader_conn, "SELECT * from gamebet where userid='" . $row['id'] . "' AND tabletype= '14' AND losewin= 'winner' ORDER BY id DESC");
        $four_won = mysqli_num_rows($four_player);

        $rows['success'] = 1;
        $rows['coins'] = $row['coins']; //+ $row['bonus']
        $rows['bonus'] = $row['bonus'];
        $rows['points'] = $row['points'];
        $rows['winning_amount'] = $row['winning_amount'];
        $rows['total_wallet_balance'] = $row['coins'] + $row['bonus'] + $row['winning_amount'];

        ////////////
        $rows['total_games_won'] = $total_games_won;
        $rows['total_games_lost'] = $total_games_lost;
        $rows['two_player_wins_total'] = $two_won;
        $rows['four_player_wins_total'] = $four_won;
    }
} else {
    $rows['success'] = 0;
    $rows['message'] = "Token or user id not matched.";
}

echo (json_encode($rows));
?>