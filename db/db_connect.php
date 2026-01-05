<?php
$conn = mysqli_connect("localhost", "root", "", "capiclean");
if (!$conn) {
    die("Error Occured" . mysqli_connect_error());
}

function validateData($data)
{
    $data = stripslashes($data);
    $data = htmlspecialchars(trim($data));
    return $data;
}