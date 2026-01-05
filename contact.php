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

<?php include ("./navbar.php") ?>

<!-- contact section start -->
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
            <form action="./contact.php" method="POST" onsubmit="return validateContact()">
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
<!-- contact section end -->

<?php include ("./footer.php") ?>