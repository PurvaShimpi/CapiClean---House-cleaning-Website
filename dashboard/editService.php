<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $getTitle = urldecode($_GET['id']);

    $sql = "SELECT * FROM `services` WHERE `title`='$getTitle'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    $oldUrl = $row['url'];
    $oldTitle = $row['title'];
    $oldDescription = $row['description'];
} else {
    $oldUrl = $_POST['editServiceOldUrl'];
    $oldTitle = $_POST['editServiceOldTitle'];
    $oldDescription = $_POST['editServiceOldDescription'];
}
?>

<?php
if (isset($_FILES["editServiceIconImage"])) {
    $file_name = $_FILES["editServiceIconImage"]["name"];
    $file_type = $_FILES["editServiceIconImage"]["type"];
    $file_tmp = $_FILES["editServiceIconImage"]["tmp_name"];

    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $extension = array("jpeg", "jpg", "png", "JPG");
    $imageSelectedFlag = true;

    if (in_array($file_ext, $extension) == false) {
        $imageSelectedFlag = false;
    }
    if ($imageSelectedFlag) {
        unlink("../images/services/" . $oldUrl);
        move_uploaded_file($file_tmp, "../images/services/" . $file_name);
    }
}

if (isset($_POST["editServiceSubmit"])) {
    $serviceImg = $file_name;
    $serviceTitle = validateData($_POST["editServiceTitle"]);
    $serviceDescription = validateData($_POST["editServiceDescription"]);

    if ($imageSelectedFlag) {
        $sql = "UPDATE `services` SET `url` = '$serviceImg', `alt` = '$serviceTitle', `title` = '$serviceTitle', `description` = '$serviceDescription'  WHERE `title` = '$oldTitle'";
    } else {
        $sql = "UPDATE `services` SET `alt` = '$serviceTitle', `title` = '$serviceTitle', `description` = '$serviceDescription'  WHERE `title` = '$oldTitle'";
    }
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: ./viewService.php");
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>Error Occurred!</strong> \'' . $serviceTitle . '\', Cannot be Updated!.
      <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
      </div>';
    }
}
?>

<?php
include ("./dashboardNavbar.php");
?>

<!-- edit service section start -->
<div class="container d-flex justify-content-center">
    <div class="mainn my-5">
        <h2>Edit Service</h2>
        <form action="./editService.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="editServiceOldUrl" value="<?php echo $oldUrl ?>">
            <input type="hidden" name="editServiceOldTitle" value="<?php echo $oldTitle ?>">
            <input type="hidden" name="editServiceOldDescription" value="<?php echo $oldDescription ?>">

            <label for="editServiceOldIconImage" class="form-label ml-3 mt-3">Old Service Icon Image</label>
            <div class="d-flex justify-content-center mb-3">
                <img src="../images/services/<?php echo $oldUrl ?>" id="editServiceOldIconImage" class="p-2"
                    style="height: 100px; border: 1px solid black; border-radius: 10px">
            </div>

            <label for="editServiceIconImage" class="form-label ml-3">Service Icon Image</label>
            <input class="form-control" type="file" accept="image/*" id="editServiceIconImage"
                name="editServiceIconImage">

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="editServiceTitle" name="editServiceTitle"
                    placeholder="Service Title *" value="<?php echo $oldTitle ?>">
                <label for="editServiceTitle">Service Title *</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="editServiceDescription" name="editServiceDescription"
                    placeholder="Service Description *" value="<?php echo $oldDescription ?>">
                <label for="editServiceDescription">Service Description *</label>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 mt-4" name="editServiceSubmit">Edit
                Service</button>
        </form>
    </div>
</div>
<!-- banner section end -->

<?php
include ("./dashboardFooter.php");
?>