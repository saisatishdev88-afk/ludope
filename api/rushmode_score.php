<?php

include('config.php');

$userid = $_POST['userid'];
$gameid = $_POST['gameid'];
$score = $_POST['score'];
mysqli_query($conn, "update gamebet set score='" . $score . "' WHERE gameid='" . $gameid . "' AND userid='" . $userid . "'");
$rows['success'] = 1;
$rows['message'] = "score successfully updated";
echo (json_encode($rows));
?>
