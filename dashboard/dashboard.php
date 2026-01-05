<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");
?>

<?php
if (isset($_POST["addFactorSubmit"])) {
    $factorValue = validateData($_POST["addFactorValue"]);
    $factorName = validateData($_POST["addFactorName"]);

    $sql = "INSERT INTO `choose_factors` VALUES ('$factorValue', '$factorName')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Factor Added!</strong> \'' . $factorName . '\', Factor is Added Successfully!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error Occurred!</strong> \'' . $factorName . '\', is Already Present!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
    }
}
?>

<?php
include ("./dashboardNavbar.php");
?>

<!-- dashboard section start -->
<div class="banner_section layout_padding pt-3">
    <div class="container text-center">
        <h1 class="banner_taital p-5">Dashboard</h1>

        <div class="dashboard-factors bg-white d-flex flex-column align-items-center">
            <div class="row">

                <?php
                $sql = "SELECT * FROM `choose_factors`";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                    <div class="col-lg-3 col-sm-6 my-2">
                        <div class="choose_box d-flex flex-column align-items-center">
                            <h1 class="client_taital"><?php echo $row['value'] ?>+</h1>
                            <h4 class="client_text"><?php echo $row['name'] ?></h4>

                            <div class="mt-1 mb-3">
                                <a href="editFactors.php?id=<?php echo urlencode($row['name']) ?>"
                                    class="btn btn-success py-2 px-3 ml-1">Update</a>
                                <a class="btn btn-danger py-2 px-3"
                                    href="./delete/deleteFactor.php?id=<?php echo urlencode($row['name']) ?>"
                                    onclick="return confirm('Are You Sure You Want To Delete This Factor?')">Delete</a>
                            </div>
                        </div>
                    </div>

                <?php } ?>

            </div>

            <button class="btn btn-primary px-4 py-4 mt-4" data-bs-toggle="modal"
                data-bs-target="#addNewDetailModal">Add New Detail</button>
        </div>
    </div>
</div>
<!-- dashboard section end -->

<!-- Add Factor Modal Start -->
<div class="modal fade" id="addNewDetailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Why Choose Us Factors</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-lg-12 m-auto">
                    <h2 class="text-center mb-3">Add New Detail</h2>
                    <div class="comment-form-wrap">
                        <form action="./dashboard.php" method="POST">
                            <div class="form-floating my-3">
                                <input type="number" class="form-control" id="factorValue" name="addFactorValue"
                                    placeholder="Factor Value *">
                                <label for="factorValue">Factor Value *</label>
                            </div>

                            <div class="form-floating my-3">
                                <input type="text" class="form-control" id="factorName" name="addFactorName"
                                    placeholder="Factor Name *">
                                <label for="factorName">Factor Name *</label>
                            </div>

                            <div class="d-flex justify-content-end my-3">
                                <button class="btn btn-primary py-3 px-5" type="submit" name="addFactorSubmit">Add
                                    Detail</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger py-2 px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- Add Factor Modal End -->

<!-- user section start -->
<div class="choose_section layout_padding">
    <div class="container d-flex flex-column align-items-center">
        <h1 class="choose_taital"><span style="color: #1f1f1f">Users</span></h1>

        <div class="col-lg-10 col-md-10 col-sm-12 mt-5 mb-5 table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Recovery Answer</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $count = 1;
                    $sql = "SELECT * FROM `users`";
                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>
                            <th scope="row"> ' . $count++ . '</th>
                            <td>' . $row['name'] . '</td>
                            <td>' . $row['email'] . '</td>
                            <td>' . $row['recovery'] . '</td>';
                        ?>
                        <td><a class="btn btn-danger py-2 px-3"
                                href="./delete/deleteUser.php?id=<?php echo urlencode($row['email']) ?>"
                                onclick="return confirm('Are You Sure You Want To Delete This User?')">Delete</a>
                        </td>
                        </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- user section end -->

<?php
include ("./dashboardFooter.php");
?>