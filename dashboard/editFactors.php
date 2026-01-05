<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  $getName = urldecode($_GET['id']);

  $sql = "SELECT * FROM `choose_factors` WHERE `name`='$getName'";
  $result = mysqli_query($conn, $sql);
  $row = mysqli_fetch_assoc($result);

  $oldValue = $row['value'];
  $oldName = $row['name'];
} else {
  $oldValue = $_POST['editFactorOldValue'];
  $oldName = $_POST['editFactorOldName'];
}
?>

<?php
if (isset($_POST["editFactorSubmit"])) {
  $factorValue = validateData($_POST['editFactorValue']);
  $factorName = validateData($_POST['editFactorName']);

  $sql = "UPDATE `choose_factors` SET `value` = '$factorValue', `name` = '$factorName' WHERE `name` = '$oldName'";
  $result = mysqli_query($conn, $sql);
  if ($result) {
    header("Location: ./dashboard.php");
  } else {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error Occurred!</strong> \'' . $oldName . '\', Cannot be Updated!.
  <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
  </div>';
  }
}
?>

<?php
include ("./dashboardNavbar.php");
?>

<!-- edit factor section start -->
<div class="container d-flex justify-content-center">
  <div class="mainn my-5">
    <h2>Edit Factors</h2>
    <form action="./editFactors.php" method="POST">
      <input type="hidden" name="editFactorOldValue" value="<?php echo $oldValue ?>">
      <input type="hidden" name="editFactorOldName" value="<?php echo $oldName ?>">

      <div class="form-floating my-3">
        <input type="number" class="form-control" id="editFactorValue" name="editFactorValue"
          placeholder="Factor Value *" value="<?php echo $oldValue ?>">
        <label for="editFactorValue">Factor Value *</label>
      </div>

      <div class="form-floating my-3">
        <input type="text" class="form-control" id="editFactorName" name="editFactorName" placeholder="Factor Name *"
          value="<?php echo $oldName ?>">
        <label for="editFactorName">Factor Name *</label>
      </div>

      <button type="submit" class="btn btn-primary px-4 py-2 mt-4" name="editFactorSubmit">Edit Factor</button>
    </form>
  </div>
</div>
<!-- edit factor section end -->

<?php
include ("./dashboardFooter.php");
?>