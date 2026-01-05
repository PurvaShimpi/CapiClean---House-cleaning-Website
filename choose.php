<?php
require ("./db/db_connect.php");
include ("./header.php");
include ("./navbar.php");
?>

<!-- choose section start -->
<div class="choose_section layout_padding">
  <div class="container">
    <h1 class="choose_taital"><span>Why </span> <img src="images/icons/heading-icon-dark.png"> <span
        style="color: #1f1f1f">Choose
        Us</span></h1>
    <p class="choose_text">At Capiclean, we are dedicated to providing exceptional house cleaning services with a
      focus on quality, reliability, and customer satisfaction.</p>
    <div class="choose_section_2 layout_padding">
      <div class="row">
        <?php
        $sql = "SELECT * FROM `choose_factors`";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
          ?>
          <div class="col-lg-3 col-sm-6">
            <div class="choose_box">
              <h1 class="client_taital"><?php echo $row['value'] ?>+</h1>
              <h4 class="client_text"><?php echo $row['name'] ?></h4>
            </div>
          </div>
        <?php } ?>
      </div>

      <?php
      $sql = "SELECT * FROM `images` WHERE `alt` = 'quote image'";
      $result = mysqli_query($conn, $sql);
      $row = mysqli_fetch_assoc($result);
      ?>

      <div class="image_3"><img src="images/<?php echo $row['url']; ?>"></div>
      <div class="container-fluid d-flex justify-content-center">
        <a href="quote.php" class="btn btn-dark mt-4 px-4 py-2">Get A Quote</a>
      </div>
    </div>
  </div>
</div>
<!-- choose section end -->

<?php
include ("./footer.php");
?>