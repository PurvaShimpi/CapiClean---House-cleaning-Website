<?php
require ("../../db/db_connect.php");

$name = urldecode($_GET['id']);

$sql = "DELETE FROM `choose_factors` WHERE `name`='$name'";
$result = mysqli_query($conn, $sql);

header("Location: ../dashboard.php");