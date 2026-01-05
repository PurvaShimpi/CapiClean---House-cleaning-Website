<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");
include ("./dashboardNavbar.php");
?>

<!-- team section start -->
<div class="services_section_2 layout_padding pt-2 container d-flex justify-content-center">
    <div class="my-5 row">

        <?php
        $count = 1;
        $sql = "SELECT * FROM `teams` ORDER BY `id`";
        $result = mysqli_query($conn, $sql);
        $total = mysqli_num_rows($result);
        while ($row = mysqli_fetch_assoc($result)) {
            ?>

            <div class="images_main_1">
                <div class="row">
                    <div class="col-sm-5">
                        <div class="image_4"><img src="../images/teams/<?php echo $row['url'] ?>" style="width: 366px">
                        </div>
                        <h6 class="follow_text">Follow Us</h6>
                        <div class="follow_social_icon">
                            <ul>
                                <li><a href="https://<?php echo urlencode($row['facebook_link']) ?>"><span
                                            class="icon-facebook"></span></a></li>
                                <li><a href="https://<?php echo urlencode($row['twitter_link']) ?>"><span
                                            class="icon-twitter"></span></a></li>
                                <li><a href="https://<?php echo urlencode($row['linkedin_link']) ?>"><span
                                            class="icon-linkedin"></span></a></li>
                                <li><a href="https://<?php echo urlencode($row['instagram_link']) ?>"><span
                                            class="icon-instagram"></span></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-7 d-flex flex-column">
                        <h2 class="consectetur_text"><?php echo $row['title'] ?></h2>
                        <p class="dummy_text"><?php echo $row['description'] ?></p>

                        <div class="d-flex justify-content-center mt-1 mb-3">
                            <a href="editTeam.php?id=<?php echo urlencode($row['title']) ?>"
                                class="btn btn-success py-2 px-3 mr-1">Update</a>
                            <a href="delete/deleteTeam.php?id=<?php echo urlencode($row['title']) ?>"
                                class="btn btn-danger py-2 px-3 mr-1"
                                onclick="return confirm('Are You Sure You Want To Delete This Team?')">Delete</a>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            $count++;
            if ($count <= $total) {
                $row = mysqli_fetch_assoc($result);
            } else {
                break;
            }
            ?>

            <div class="images_main">
                <div class="row">
                    <div class="col-sm-7 d-flex flex-column">
                        <h2 class="consectetur_text_1"><?php echo $row['title'] ?></h2>
                        <p class="dummy_text_1"><?php echo $row['description'] ?></p>

                        <div class="d-flex justify-content-center mt-1 mb-3">
                            <a href="editTeam.php?id=<?php echo urlencode($row['title']) ?>"
                                class="btn btn-success py-2 px-3 mr-1">Update</a>
                            <a href="delete/deleteTeam.php?id=<?php echo urlencode($row['title']) ?>"
                                class="btn btn-danger py-2 px-3 mr-1"
                                onclick="return confirm('Are You Sure You Want To Delete This Team?')">Delete</a>
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <div class="image_4"><img src="../images/teams/<?php echo $row['url'] ?>" style="width: 366px">
                        </div>
                        <h6 class="follow_text">Follow Us</h6>
                        <div class="follow_social_icon">
                            <ul>
                                <li><a href="https://<?php echo urlencode($row['facebook_link']) ?>"><span
                                            class="icon-facebook"></span></a></li>
                                <li><a href="https://<?php echo urlencode($row['twitter_link']) ?>"><span
                                            class="icon-twitter"></span></a></li>
                                <li><a href="https://<?php echo urlencode($row['linkedin_link']) ?>"><span
                                            class="icon-linkedin"></span></a></li>
                                <li><a href="https://<?php echo urlencode($row['instagram_link']) ?>"><span
                                            class="icon-instagram"></span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <?php
            $count++;
        }
        ?>

    </div>
</div>
<!-- team section end -->


<?php
include ("./dashboardFooter.php");
?>