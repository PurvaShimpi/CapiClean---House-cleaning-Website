<?php
require ("../../db/db_connect.php");

$email = urldecode($_GET['id']);

$sql = "DELETE FROM `users` WHERE `email`='$email'";
$result = mysqli_query($conn, $sql);

header("Location: ../dashboard.php");