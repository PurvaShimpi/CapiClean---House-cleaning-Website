<?php
require ("./db/db_connect.php");
include ("./header.php");
include ("./navbar.php");
?>

<!-- about section start -->
<div class="about_section layout_padding">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <div class="image_2">
          <?php
          $sql = "SELECT * FROM `images` WHERE `alt` = 'about image'";
          $result = mysqli_query($conn, $sql);
          $row = mysqli_fetch_assoc($result);
          ?>

          <img src="images/<?php echo $row['url']; ?>">
        </div>
      </div>
      <div class="col-md-6">
        <h1 class="services_taital"><span>About </span> <img src="images/icons/heading-icon-dark.png"> <span
            style="color: #1f1f1f">Cleaning</span></h1>
        <p class="ipsum_text">Welcome to Capclean!
          At Capclean, we are dedicated to providing exceptional house cleaning services that ensure your home is
          spotless and inviting. Our professional team uses advanced cleaning techniques and eco-friendly products to
          deliver a thorough clean, tailored to meet your specific needs. Whether you need regular maintenance, deep
          cleaning, or specialized services, Capclean is here to make your home shine. Experience the difference of a
          meticulously clean home with Capclean—your trusted partner in maintaining a healthy and beautiful living
          space. Contact us today to schedule your next cleaning!
        </p>
        <p class="ipsum_text"> A clean home is essential for your comfort and well-being. At Capiclean, we offer a
          range of house cleaning services tailored to fit your lifestyle and needs, ensuring your home remains a
          sanctuary of cleanliness and tranquility.</p>
      </div>
    </div>
  </div>
</div>
<!-- about section end -->

<?php 
include ("./footer.php");
?>