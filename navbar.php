<body>
  <!--header section start -->
  <div class="header_section background_bg">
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
  </div>
  <!-- header section end -->