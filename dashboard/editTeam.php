<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $getTitle = urldecode($_GET['id']);

    $sql = "SELECT * FROM `teams` WHERE `title`='$getTitle'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    $oldUrl = $row['url'];
    $oldTitle = $row['title'];
    $oldDescription = $row['description'];
    $oldFacebookLink = $row['facebook_link'];
    $oldTwitterLink = $row['twitter_link'];
    $oldLinkedInLink = $row['linkedin_link'];
    $oldInstagramLink = $row['instagram_link'];
} else {
    $oldUrl = $_POST['editTeamOldUrl'];
    $oldTitle = $_POST['editTeamOldTitle'];
    $oldDescription = $_POST['editTeamOldDescription'];
    $oldFacebookLink = $_POST['editTeamOldFacebookLink'];
    $oldTwitterLink = $_POST['editTeamOldTwitterLink'];
    $oldLinkedInLink = $_POST['editTeamOldLinkedInLink'];
    $oldInstagramLink = $_POST['editTeamOldInstagramLink'];
}

?>

<?php
if (isset($_FILES["editTeamIconImage"])) {
    $file_name = $_FILES["editTeamIconImage"]["name"];
    $file_type = $_FILES["editTeamIconImage"]["type"];
    $file_tmp = $_FILES["editTeamIconImage"]["tmp_name"];

    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
    $extension = array("jpeg", "jpg", "png", "JPG", "svg");
    $imageSelectedFlag = true;

    if (in_array($file_ext, $extension) == false) {
        $imageSelectedFlag = false;
    }
    if ($imageSelectedFlag) {
        unlink("../images/teams/" . $oldUrl);
        move_uploaded_file($file_tmp, "../images/teams/" . $file_name);
    }
}

if (isset($_POST["editTeamSubmit"])) {
    $teamImg = $file_name;
    $teamTitle = validateData($_POST["editTeamTitle"]);
    $teamDescription = validateData($_POST["editTeamDescription"]);
    $teamFacebookLink = validateData($_POST["editTeamFacebookLink"]);
    $teamTwitterLink = validateData($_POST["editTeamTwitterLink"]);
    $teamLinkedInLink = validateData($_POST["editTeamLinkedInLink"]);
    $teamInstagramLink = validateData($_POST["editTeamInstagramLink"]);

    if ($imageSelectedFlag) {
        $sql = "UPDATE `teams` SET `url` = '$teamImg', `alt` = '$teamTitle', `title` = '$teamTitle', `description` = '$teamDescription', `facebook_link` = '$teamFacebookLink', `twitter_link` = '$teamTwitterLink', `linkedin_link` = '$teamLinkedInLink', `instagram_link` = '$teamInstagramLink' WHERE `title` = '$oldTitle'";
    } else {
        $sql = "UPDATE `teams` SET `alt` = '$teamTitle', `title` = '$teamTitle', `description` = '$teamDescription', `facebook_link` = '$teamFacebookLink', `twitter_link` = '$teamTwitterLink', `linkedin_link` = '$teamLinkedInLink', `instagram_link` = '$teamInstagramLink' WHERE `title` = '$oldTitle'";
    }
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: ./viewTeams.php");
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>Error Occurred!</strong> \'' . $teamTitle . '\', Cannot be Updated!.
      <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
      </div>';
    }
}
?>

<?php
include ('./dashboardNavbar.php');
?>

<!-- edit team section start -->
<div class="container d-flex justify-content-center">
    <div class="mainn my-5">
        <h2>Edit Team</h2>
        <form action="./editTeam.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="editTeamOldUrl" value="<?php echo $oldUrl ?>">
            <input type="hidden" name="editTeamOldTitle" value="<?php echo $oldTitle ?>">
            <input type="hidden" name="editTeamOldDescription" value="<?php echo $oldDescription ?>">
            <input type="hidden" name="editTeamOldFacebookLink" value="<?php echo $oldFacebookLink ?>">
            <input type="hidden" name="editTeamOldTwitterLink" value="<?php echo $oldTwitterLink ?>">
            <input type="hidden" name="editTeamOldLinkedInLink" value="<?php echo $oldLinkedInLink ?>">
            <input type="hidden" name="editTeamOldInstagramLink" value="<?php echo $oldInstagramLink ?>">

            <label for="editTeamOldIconImage" class="form-label ml-3 mt-3">Old Team Icon Image</label>
            <div class="d-flex justify-content-center mb-3">
                <img src="../images/teams/<?php echo $oldUrl ?>" id="editTeamOldIconImage" class="p-2"
                    style="height: 100px; border: 1px solid black; border-radius: 10px">
            </div>

            <label for="editTeamIconImage" class="form-label ml-3">Team Icon Image</label>
            <input class="form-control" type="file" accept="image/*" id="editTeamIconImage" name="editTeamIconImage">

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="editTeamTitle" name="editTeamTitle"
                    placeholder="Team Title *" value="<?php echo $oldTitle ?>">
                <label for="editTeamTitle">Team Title *</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="editTeamDescription" name="editTeamDescription"
                    placeholder="Team Description *" value="<?php echo $oldDescription ?>">
                <label for="editTeamDescription">Team Description *</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="editTeamFacebookLink" name="editTeamFacebookLink"
                    placeholder="Team Facebook Link" value="<?php echo $oldFacebookLink ?>">
                <label for="editTeamFacebookLink">Team Facebook Link</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="editTeamTwitterLink" name="editTeamTwitterLink"
                    placeholder="Team Twitter Link" value="<?php echo $oldTwitterLink ?>">
                <label for="editTeamTwitterLink">Team Twitter Link</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="editTeamLinkedInLink" name="editTeamLinkedInLink"
                    placeholder="Team LinkedIn Link" value="<?php echo $oldLinkedInLink ?>">
                <label for="editTeamLinkedInLink">Team LinkedIn Link</label>
            </div>

            <div class="form-floating my-3">
                <input type="text" class="form-control" id="editTeamInstagramLink" name="editTeamInstagramLink"
                    placeholder="Team Instagram Link" value="<?php echo $oldInstagramLink ?>">
                <label for="editTeamInstagramLink">Team Instagram Link</label>
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 mt-4" name="editTeamSubmit">Edit Team</button>
        </form>
    </div>
</div>
<!-- edit team section end -->

<?php
include ("./dashboardFooter.php");
?>