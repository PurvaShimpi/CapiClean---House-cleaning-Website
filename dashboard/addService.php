<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");
?>

<?php
if (isset($_FILES["addServiceIconImage"])) {
    $errors = array();

    $file_name = $_FILES["addServiceIconImage"]["name"];
    $file_type = $_FILES["addServiceIconImage"]["type"];
    $file_tmp = $_FILES["addServiceIconImage"]["tmp_name"];

    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $extension = array("jpeg", "jpg", "png", "JPG");

    if (in_array($file_ext, $extension) == false) {
        $errors[] = "This File Extension is not Allowed!";
    }
    if (empty($errors)) {
        if (!file_exists("../images/services/" . $file_name)) {
            move_uploaded_file($file_tmp, "../images/services/" . $file_name);
        }
    } else {
        print_r($errors);
        die();
    }
}

if (isset($_POST["addServiceSubmit"])) {
    $serviceImg = $file_name;
    $serviceTitle = validateData($_POST["addServiceTitle"]);
    $serviceDescription = validateData($_POST["addServiceDescription"]);

    $sql = "SELECT * FROM `services` WHERE `url` = '$serviceImg'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error Occurred!</strong> A File Having Same Name is Already Present. Try Changing Filename!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
    } else {
        $sql = "SELECT * FROM `services`";
        $result = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($result);
        $count++;

        $sql = "INSERT INTO `services` VALUES ('$count', '$serviceImg', '$serviceTitle', '$serviceTitle', '$serviceDescription')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Service Added!</strong> \'' . $serviceTitle . '\', Service is Added Successfully!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error Occurred!</strong> \'' . $serviceTitle . '\', Service Already Exists!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
            unlink("../images/services/" . $serviceImg);
        }
    }
}

?>

<?php 
include ("./dashboardNavbar.php");
?>

<!-- add service section start -->
<div class="container d-flex justify-content-center">
    <div class="mainn my-5">
        <h2>Add New Service</h2>
        <form action="./addService.php" method="POST" enctype="multipart/form-data">
            <label for="addServiceIconImage" class="form-label ml-3">Service Icon Image</label>
            <input class="form-control" type="file" accept="image/*" id="addServiceIconImage"
                name="addServiceIconImage">

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="addServiceTitle" name="addServiceTitle"
                    placeholder="Service Title *">
                <label for="addServiceTitle">Service Title *</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="addServiceDescription" name="addServiceDescription"
                    placeholder="Service Description *">
                <label for="addServiceDescription">Service Description *</label>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 mt-4" name="addServiceSubmit">Add
                Service</button>
        </form>
    </div>
</div>
<!-- add team section end -->

<?php 
include ("./dashboardFooter.php");
?>