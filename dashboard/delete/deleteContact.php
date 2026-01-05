<?php
require ("../../db/db_connect.php");

$email = urldecode($_GET['id']);

$sql = "DELETE FROM `contact_quories` WHERE `email`='$email'";
$result = mysqli_query($conn, $sql);

header("Location: ../contactQuories.php");