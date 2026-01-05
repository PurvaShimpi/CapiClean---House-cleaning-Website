<?php
require ("./db/db_connect.php");
include ("./header.php");
?>

<?php
if (isset($_POST["contactSubmit"])) {
  $contactName = validateData($_POST["contactName"]);
  $contactEmail = validateData($_POST["contactEmail"]);
  $contactSubject = validateData($_POST["contactSubject"]);
  $contactMessage = validateData($_POST["contactMessage"]);

  $sql = "INSERT INTO `contact_quories` VALUES ('$contactName', '$contactEmail', '$contactSubject', '$contactMessage')";
  $result = mysqli_query($conn, $sql);
  if ($result) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Data Submitted!</strong> \'' . $contactName . '\', Your Query is Submitted Successfully!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
  } else {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error Occurred!</strong> Query Already Submitted by \'' . $contactEmail . '\' Email!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
  }
}
?>

<!--header section start -->
<div class="header_section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-3">
        <?php
        $sql = "SELECT * FROM `images` WHERE `alt` = 'logo'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);
        ?>

        <div class="logo">
          <a href="./index.php">
            <img src="./images/<?php echo $row['url'] ?>">
          </a>
        </div>
      </div>
      <div class="col-md-9">
        <div class="menu_text">
          <ul>
            <div class="togle_3">
              <div class="menu_main">
                <div class="padding_left0"><a href="./register.php">Register</a>
                  <span class="padding_left0"><a href="./login.php">Login</a></span>
                </div>
              </div>
            </div>
            <div id="myNav" class="overlay">
              <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
              <div class="overlay-content">
                <a href="./index.php">Home</a>
                <a href="./services.php">Services</a>
                <a href="./about.php">About</a>
                <a href="./choose.php">Choose</a>
                <a href="./team.php">Team</a>
                <a href="./contact.php">Contact Us</a>
              </div>
            </div>
            <span class="navbar-toggler-icon"></span>
            <span onclick="openNav()"><img src="./images/icons/toggle-icon.png" class="toggle_menu"></span>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- banner section start -->
  <div class="banner_section layout_padding">
    <div class="container">
      <div class="row">
        <div class="col-sm-5">
          <h1 class="banner_taital">best for your</h1>
          <h1 class="banner_taital_1">house clean</h1>
          <p class="banner_text">Experience a spotless home with Capiclean! Book your personalized cleaning service
            today and relax while we handle the rest. </p>

          <div class="contact_bt">
            <a href="./contact.php">CONTACT US
              <span class="icon-arrow-right"></span>
            </a>
          </div>
        </div>
        <div class="col-sm-2">
          <div class="play_icon"><a href="#"><img src="./images/play-icon.png"></a></div>
        </div>
        <div class="col-sm-5">
          <?php
          $sql = "SELECT * FROM `images` WHERE `alt` = 'banner image'";
          $result = mysqli_query($conn, $sql);
          $row = mysqli_fetch_assoc($result);
          ?>

          <div><img src="./images/<?php echo $row['url'] ?>" class="image_1"></div>
        </div>
      </div>
    </div>
  </div>
  <!-- banner section end -->
</div>
<!-- header section end -->

<!-- services section start -->
<div class="services_section layout_padding">
  <div class="container">
    <h1 class="services_taital">
      <span>Our</span>
      <img src="images/icons/heading-icon-dark.png">
      <span style="color: #1f1f1f">Services</span>
    </h1>
    <p class="services_text"> Transform your living space with our professional cleaning services. Enjoy the freshness
      and comfort of a meticulously clean home!</p>
    <div id="main_slider" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
        <?php
        $count = 1;
        $sql = "SELECT * FROM `services` ORDER BY `id`";
        $result = mysqli_query($conn, $sql);
        $i = 1;
        $flag = false;
        $total = mysqli_num_rows($result);
        while ($row = mysqli_fetch_assoc($result)) {
          ?>

          <div class="carousel-item <?php if ($count == 1) {
            echo 'active';
          } ?>">
            <div class="services_section_2 layout_padding">
              <div class="row">
                <div class="col-md-6">
                  <div class="box_section">
                    <div class="tile_img">
                      <img src="./images/services/<?php echo $row['url'] ?>">
                    </div>
                    <h3 class="tile_text"><?php echo $row['title'] ?></h3>
                    <p class="lorem_text"><?php echo $row['description'] ?></p>
                  </div>
                </div>
                <?php
                $i++;
                if ($i <= $total) {
                  $row = mysqli_fetch_assoc($result);
                } else {
                  $result = mysqli_query($conn, $sql);
                  $row = mysqli_fetch_assoc($result);
                  $flag = true;
                }
                ?>
                <div class="col-md-6">
                  <div class="box_section">
                    <div class="tile_img">
                      <img src="./images/services/<?php echo $row['url'] ?>">
                    </div>
                    <h3 class="tile_text"><?php echo $row['title'] ?></h3>
                    <p class="lorem_text"><?php echo $row['description'] ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <?php
          $i++;
          $count++;
          if ($flag) {
            break;
          }
        }
        ?>
      </div>
      <a class="carousel-control-prev" href="#main_slider" role="button" data-slide="prev">
        <i class="icon-angle-left"></i>
      </a>
      <a class="carousel-control-next" href="#main_slider" role="button" data-slide="next">
        <i class="icon-angle-right"></i>
      </a>
    </div>
  </div>
</div>
<!-- services section start -->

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

          <img src="./images/<?php echo $row['url']; ?>">
        </div>
      </div>
      <div class="col-md-6">
        <h1 class="services_taital"><span>About </span> <img src="./images/icons/heading-icon-dark.png"> <span
            style="color: #1f1f1f">Cleaning</span></h1>
        <p class="ipsum_text"> A clean home is essential for your comfort and well-being. At Capiclean, we offer a
          range of house cleaning services tailored to fit your lifestyle and needs, ensuring your home remains a
          sanctuary of cleanliness and tranquility.</p>
        <div class="contact_bt_1">
          <a href="./about.php">READ MORE <span class="icon-arrow-right"></span></a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- about section end -->

<!-- choose section start -->
<div class="choose_section layout_padding">
  <div class="container">
    <h1 class="choose_taital"><span>Why </span> <img src="./images/icons/heading-icon-dark.png"> <span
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

      <div class="image_3"><img src="./images/<?php echo $row['url']; ?>"></div>
      <div class="container-fluid d-flex justify-content-center">
        <a href="quote.php" class="btn btn-dark mt-4 px-4 py-2">Get A Quote</a>
      </div>
    </div>
  </div>
</div>
<!-- choose section end -->

<!-- team section start -->
<div class="team_section layout_padding">
  <div class="container">
    <h1 class="choose_taital"><span>Our </span> <img src="images/icons/heading-icon-dark.png"> <span
        style="color: #1f1f1f">Teams</span>
    </h1>
    <p class="choose_text">Our experienced team uses eco-friendly products to ensure your home is spotless and safe
      for your family. </p>
    <div class="team_section_2 layout_padding">
      <div class="container">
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
                <div class="image_4"><img src="images/teams/<?php echo $row['url'] ?>" style="width: 366px"></div>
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
                          class="icon-instagram"></span></a>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="col-sm-7">
                <h2 class="consectetur_text"><?php echo $row['title'] ?></h2>
                <p class="dummy_text"><?php echo $row['description'] ?></p>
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
              <div class="col-sm-7">
                <h2 class="consectetur_text_1"><?php echo $row['title'] ?></h2>
                <p class="dummy_text_1"><?php echo $row['description'] ?></p>
              </div>
              <div class="col-sm-5">
                <div class="image_4"><img src="images/teams/<?php echo $row['url'] ?>" style="width: 366px"></div>
                <h6 class="follow_text">Follow Us</h6>
                <div class="follow_social_icon">
                  <ul>
                    <li><a href="<?php echo urlencode($row['facebook_link']) ?>"><span class="icon-facebook"></span></a>
                    </li>
                    <li><a href="<?php echo urlencode($row['twitter_link']) ?>"><span class="icon-twitter"></span></a>
                    </li>
                    <li><a href="<?php echo urlencode($row['linkedin_link']) ?>"><span class="icon-linkedin"></span></a>
                    </li>
                    <li><a href="<?php echo urlencode($row['instagram_link']) ?>"><span class="icon-instagram"></span></a>
                    </li>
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
  </div>
</div>
<!-- team section end -->

<!-- footer section start -->
<div class="footer_section layout_padding">
  <div class="container">
    <div class="footer_main">
      <div class="footer_left">
        <h1 class="contact_taital"><span>Contact </span> <img src="images/icons/heading-icon-light.png">
          <span>Us</span>
        </h1>
      </div>
      <div class="footer_left">
        <div class="location_text">
          <a href="#" class="d-flex align-items-center float-right">
            <span class="icon-map-marker" style="font-size: 35px;"></span>
            <span class="padding_left_15">Locations</span>
          </a>
        </div>
      </div>
      <div class="footer_left">
        <div class="location_text">
          <a href="#" class="d-flex align-items-center float-right">
            <span class="icon-phone" style="font-size: 35px;"></span>
            <span class="padding_left_15">+91 9876543210</span>
          </a>
        </div>
      </div>
      <div class="footer_left">
        <div class="location_text">
          <a href="#" class="d-flex align-items-center float-right">
            <span class="icon-mail_outline" style="font-size: 35px;"></span>
            <span class="padding_left_15">demo@gmail.com</span>
          </a>
        </div>
      </div>
    </div>
    <div class="contact_section">
      <div class="row">
        <div class="col-md-6">
          <div class="mail_section">
            <form action="./" method="POST" onsubmit="return validateContact()">
              <input type="" class="email_text" placeholder="Name *" id="contactName" name="contactName">
              <p class="text-danger px-2 m-0" id="contactNameError">&nbsp;</p>
              <input type="" class="email_text" placeholder="Email *" id="contactEmail" name="contactEmail">
              <p class="text-danger px-2 m-0" id="contactEmailError">&nbsp;</p>
              <input type="" class="email_text" placeholder="Subject *" id="contactSubject" name="contactSubject">
              <p class="text-danger px-2 m-0" id="contactSubjectError">&nbsp;</p>
              <textarea class="massage_text" placeholder="Message" id="contactMessage" name="contactMessage"></textarea>
              <p class="text-danger px-2 m-0" id="contactMessageError">&nbsp;</p>

              <button type="submit" class="btn btn-primary px-4 py-2 mt-4" name="contactSubmit">Send</button>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="map_main">
            <div class="map-responsive">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3715.791538818537!2d74.89007127479023!3d21.3587162803744!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdf320bcfa5ae67%3A0x7690b994f90575b2!2sR.%20C.%20Patel%20Polytechnic%20college!5e0!3m2!1sen!2sin!4v1720505965623!5m2!1sen!2sin"
                width="600" height="370" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
          <div class="social_icon">
            <div class="follow_social_icon">
              <ul>
                <li><a href="#"><span class="icon-facebook"></span></a></li>
                <li><a href="#"><span class="icon-twitter"></span></a></li>
                <li><a href="#"><span class="icon-linkedin"></span></a></li>
                <li><a href="#"><span class="icon-instagram"></span></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- footer section end -->

<?php include ("./footer.php"); ?>