<?php
require ("../../db/db_connect.php");

$title = urldecode($_GET['id']);

$sql = "SELECT `url` FROM `services` WHERE `title` = '$title'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_array($result);
unlink("../../images/services/" . $row['url']);

$sql = "DELETE FROM `services` WHERE `title`='$title'";
$result = mysqli_query($conn, $sql);

header("Location: ../viewService.php");