<?php
require ("./db/db_connect.php");
include ("./header.php");
include ("./navbar.php");
?>

<!-- services section start -->
<div class="services_section_2 layout_padding pt-2 container d-flex justify-content-center">
  <div class="my-5 row">
    <h1 class="services_taital">
      <span>Our</span>
      <img src="images/icons/heading-icon-dark.png">
      <span style="color: #1f1f1f">Services</span>
    </h1>
    <p class="services_text"> Transform your living space with our professional cleaning services. Enjoy the freshness
      and comfort of a meticulously clean home!</p>

    <?php
    $sql = "SELECT * FROM `services` ORDER BY `id`";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
      ?>

      <div class="col-md-6 my-2 d-flex flex-column align-items-center">
        <div class="box_section">
          <div class="tile_img">
            <img src="./images/services/<?php echo $row['url'] ?>">
          </div>
          <h3 class="tile_text"><?php echo $row['title'] ?></h3>
          <p class="lorem_text"><?php echo $row['description'] ?></p>
        </div>
      </div>

    <?php } ?>

  </div>
</div>
<!-- services section end -->

<?php include ("./footer.php") ?>