<?php
require ("./db/db_connect.php");
include ("./header.php");
include ("./navbar.php");
?>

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

<?php include ("./footer.php") ?>