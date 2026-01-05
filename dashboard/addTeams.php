<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");
?>

<?php
if (isset($_FILES["addTeamIconImage"])) {
    $errors = array();

    $file_name = $_FILES["addTeamIconImage"]["name"];
    $file_type = $_FILES["addTeamIconImage"]["type"];
    $file_tmp = $_FILES["addTeamIconImage"]["tmp_name"];

    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $extension = array("jpeg", "jpg", "png", "JPG");

    if (in_array($file_ext, $extension) == false) {
        $errors[] = "This File Extension is not Allowed!";
    }
    if (empty($errors)) {
        if (!file_exists("../images/teams/" . $file_name)) {
            move_uploaded_file($file_tmp, "../images/teams/" . $file_name);
        }
    } else {
        print_r($errors);
        die();
    }
}

if (isset($_POST["addTeamSubmit"])) {
    $teamImg = $file_name;
    $teamTitle = validateData($_POST["addTeamTitle"]);
    $teamDescription = validateData($_POST["addTeamDescription"]);
    $teamFacebookLink = validateData($_POST["addTeamFacebookLink"]);
    $teamTwitterLink = validateData($_POST["addTeamTwitterLink"]);
    $teamLinkedInLink = validateData($_POST["addTeamLinkedInLink"]);
    $teamInstagramLink = validateData($_POST["addTeamInstagramLink"]);

    $sql = "SELECT * FROM `teams` WHERE `url` = '$teamImg'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error Occurred!</strong> A File Having Same Name is Already Present. Try Changing Filename!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
    } else {
        $sql = "SELECT * FROM `teams`";
        $result = mysqli_query($conn, $sql);
        $count = mysqli_num_rows($result);
        $count++;

        $sql = "INSERT INTO `teams` VALUES ('$count', '$teamImg', '$teamTitle', '$teamTitle', '$teamDescription', '$teamFacebookLink', '$teamTwitterLink', '$teamLinkedInLink', '$teamInstagramLink')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Team Added!</strong> \'' . $teamTitle . '\', Team is Added Successfully!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error Occurred!</strong> \'' . $teamTitle . '\', Team Already Exists!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
            unlink("../images/teams/" . $teamImg);
        }
    }
}
?>

<?php
include ("./dashboardNavbar.php");
?>

<!-- add team section start -->
<div class="container d-flex justify-content-center">
    <div class="mainn my-5">
        <h2>Add New Team</h2>
        <form action="./addTeams.php" method="POST" enctype="multipart/form-data">
            <label for="addTeamIconImage" class="form-label ml-3">Team Icon Image</label>
            <input class="form-control" type="file" accept="image/*" id="addTeamIconImage" name="addTeamIconImage">

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="addTeamTitle" name="addTeamTitle"
                    placeholder="Team Title *">
                <label for="addTeamTitle">Team Title *</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="addTeamDescription" name="addTeamDescription"
                    placeholder="Team Description *">
                <label for="addTeamDescription">Team Description *</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="addTeamFacebookLink" name="addTeamFacebookLink"
                    placeholder="Team Facebook Link">
                <label for="addTeamFacebookLink">Team Facebook Link</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="addTeamTwitterLink" name="addTeamTwitterLink"
                    placeholder="Team Twitter Link">
                <label for="addTeamTwitterLink">Team Twitter Link</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="addTeamLinkedInLink" name="addTeamLinkedInLink"
                    placeholder="Team LinkedIn Link">
                <label for="addTeamLinkedInLink">Team LinkedIn Link</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="addTeamInstagramLink" name="addTeamInstagramLink"
                    placeholder="Team Instagram Link">
                <label for="addTeamInstagramLink">Team Instagram Link</label>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 mt-4" name="addTeamSubmit">Add Team</button>
        </form>
    </div>
</div>
<!-- add team section end -->


<?php
include ("./dashboardFooter.php");
?>