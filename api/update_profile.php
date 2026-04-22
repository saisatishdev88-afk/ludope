<?php

include('config.php');

$userid = $_REQUEST['uid'];
$name = $_REQUEST['name'];
$email = $_REQUEST['email'];
$mobile = $_REQUEST['mobile'];

$sql = mysqli_query($reader_conn, "SELECT * FROM users WHERE id='" . $userid . "'");

$games_won = mysqli_query($reader_conn, "SELECT COALESCE(COUNT(id),0) as total from gamebet where userid = '" . $userid . "' AND losewin = 'winner' ");
$games_lost = mysqli_query($reader_conn, "SELECT COALESCE(COUNT(id),0) as total from gamebet where userid = '" . $userid . "' AND losewin is NULL AND status = 'completed' ");
$total_games_won = mysqli_fetch_assoc($games_won)['total'];
$total_games_lost = mysqli_fetch_assoc($games_lost)['total'];

$two_player = mysqli_query($reader_conn, "SELECT * from gamebet where userid='" . $userid . "' AND tabletype= '12' AND losewin= 'winner' ORDER BY id DESC");
$two_won = mysqli_num_rows($two_player);

$four_player = mysqli_query($reader_conn, "SELECT * from gamebet where userid='" . $userid . "' AND tabletype= '14' AND losewin= 'winner' ORDER BY id DESC");
$four_won = mysqli_num_rows($four_player);

$existed_name = mysqli_query($reader_conn, "SELECT name from users where id='" . $userid . "'");
$last_name = mysqli_fetch_assoc($existed_name)['name'];

$profile_name = mysqli_query($reader_conn, "SELECT profile_update from users where id='" . $userid . "'");
$is_profile_status = mysqli_fetch_assoc($profile_name)['profile_update'];

$count = mysqli_num_rows($sql);
if ($count > 0) {

    if ($is_profile_status == 'no') {
        if ($last_name == $name) {
            $name_update = 'no';
            $insertquery = mysqli_query($conn, "update users set mobile='$mobile',email='$email',profile_update='$name_update' WHERE id='" . $userid . "'");
        } else {
            $name_update = 'yes';
            $insertquery = mysqli_query($conn, "update users set mobile='$mobile', name='$name', email='$email', profile_update='$name_update' WHERE id='" . $userid . "'");
        }
    } else {
        $insertquery = mysqli_query($conn, "update users set mobile='$mobile',email='$email' WHERE id='" . $userid . "'");
    }

    //$insertquery = mysqli_query($conn, "update users set mobile='$mobile', name='$name', email='$email', profile_update='$name_update' WHERE id='" . $userid . "'");
    $insertquery;

    $rows['success'] = 1;
    $rows['profile_name'] = $is_profile_status;
    $rows['message'] = "Profile has been changed successfully.";
//    $rows['data'] = ['total_games_won' => !empty($total_games_won) ? $total_games_won : (string) 0,
//        'total_games_lost' => !empty($total_games_lost) ? $total_games_lost : (string) 0,
//        'total_two_player_wins' => !empty($two_won) ? $two_won : (string) 0,
//        'total_four_player_wins' => !empty($four_won) ? $four_won : (string) 0];
} else {

    $rows['success'] = 0;
    $rows['message'] = "Something went wrong please try again later.";
    //$rows['data'] = [];
}

echo (json_encode($rows));
?>
