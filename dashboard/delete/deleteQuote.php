<?php
require ("../../db/db_connect.php");

$email = urldecode($_GET['id']);

$sql = "DELETE FROM `quote_quories` WHERE `email`='$email'";
$result = mysqli_query($conn, $sql);

header("Location: ../quoteQuories.php");