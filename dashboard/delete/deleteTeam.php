<?php
require ("../../db/db_connect.php");

$title = urldecode($_GET['id']);

$sql = "SELECT `url` FROM `teams` WHERE `title` = '$title'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
unlink("../../images/teams/" . $row['url']);

$sql = "DELETE FROM `teams` WHERE `title`='$title'";
$result = mysqli_query($conn, $sql);

header("Location: ../viewTeams.php");