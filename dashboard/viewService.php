<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");
include ("./dashboardNavbar.php");
?>

<!-- service section start -->
<div class="services_section_2 layout_padding pt-2 container d-flex justify-content-center">
    <div class="my-5 row">

        <?php
        $sql = "SELECT * FROM `services` ORDER BY `id`";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
            ?>

            <div class="col-md-6 my-2 d-flex flex-column align-items-center">
                <div class="box_section">
                    <div class="tile_img">
                        <img src="../images/services/<?php echo $row['url'] ?>">
                    </div>
                    <h3 class="tile_text"><?php echo $row['title'] ?></h3>
                    <p class="lorem_text"><?php echo $row['description'] ?></p>
                </div>

                <div class="d-flex justify-content-center mt-1 mb-3">
                    <a href="editService.php?id=<?php echo urlencode($row['title']) ?>"
                        class="btn btn-success py-2 px-3 mr-1">Update</a>
                    <a href="delete/deleteService.php?id=<?php echo urlencode($row['title']) ?>"
                        class="btn btn-danger py-2 px-3 mr-1"
                        onclick="return confirm('Are You Sure You Want To Delete This Service?')">Delete</a>
                </div>
            </div>

        <?php } ?>

    </div>
</div>
<!-- service section end -->

<?php
include ("./dashboardFooter.php");
?>