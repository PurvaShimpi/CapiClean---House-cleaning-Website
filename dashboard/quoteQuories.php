<?php
require ("../db/db_connect.php");
include ("./dashboardHeader.php");
include ("./dashboardNavbar.php");
?>

<!-- quote quories section start -->
<div class="services_section_2 layout_padding pt-2 container d-flex justify-content-center">
    <div class="mainn my-5 col-lg-12 col-md-12 col-sm-12">

        <div class="row justify-content-center pb-4">
            <div class="col-12 heading-section text-center ftco-animate">
                <h1>Quote Quories</h1>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            <div class="col-lg-11 col-md-12 col-sm-12 mb-5 table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Query Subject</th>
                            <th scope="col">Query Message</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $count = 1;
                        $sql = "SELECT * FROM `quote_quories`";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>
                                    <th scope='row'>" . $count++ . "</th>
                                    <td>" . $row['name'] . "</td>
                                    <td>" . $row['email'] . "</td>
                                    <td>" . $row['subject'] . "</td>
                                    <td>" . $row['message'] . "</td>
                                    <td><a class='btn btn-primary py-2 px-3'
                                        href='mailto:" . $row["email"] . "?subject=" . urlencode($row["subject"]) . "'>Respond</a>
                                    </td>";
                            ?>

                            <td><a class="btn btn-danger py-2 px-3"
                                    href="./delete/deleteQuote.php?id=<?php echo urlencode($row['email']) ?>"
                                    onclick="return confirm('Are You Sure You Want To Delete This Query?')">Delete</a>
                            </td>
                            </tr>

                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- quote quories section end -->

<?php
include ("./dashboardFooter.php");
?>