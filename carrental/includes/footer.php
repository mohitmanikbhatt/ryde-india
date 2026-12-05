<?php
if (isset($_POST['emailsubscibe'])) {
    $subscriberemail = trim($_POST['subscriberemail'] ?? '');
    if (!filter_var($subscriberemail, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid email address.');</script>";
    } else {
        $sql = "SELECT SubscriberEmail FROM tblsubscribers WHERE SubscriberEmail = :subscriberemail";
        $query = $dbh->prepare($sql);
        $query->bindParam(':subscriberemail', $subscriberemail, PDO::PARAM_STR);
        $query->execute();
        if ($query->rowCount() > 0) {
            echo "<script>alert('You are already subscribed to Ryde India updates.');</script>";
        } else {
            $sql = "INSERT INTO tblsubscribers(SubscriberEmail) VALUES(:subscriberemail)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':subscriberemail', $subscriberemail, PDO::PARAM_STR);
            $query->execute();
            if ($dbh->lastInsertId()) {
                echo "<script>alert('Subscribed successfully! Welcome to Ryde India.');</script>";
            } else {
                echo "<script>alert('Something went wrong. Please try again.');</script>";
            }
        }
    }
}
?>
<footer>
  <div class="footer-top">
    <div class="container">
      <div class="row">
        <div class="col-md-4 col-sm-6">
          <h6>Ryde India</h6>
          <p style="color:#94a3b8; font-size:13.5px; line-height:1.7;">
            Pan-India self-drive &amp; chauffeur-driven car rentals. Built by <strong>Mohit Manik Bhatt</strong> (Haldwani, Uttarakhand) with transparent INR (₹) pricing.
          </p>
          <p style="color:#cbd5e1; font-size:13px; margin-bottom:0;">
            <i class="fa fa-phone" style="color:#fb7185;"></i> +91 9458162649 &nbsp;&bull;&nbsp;
            <i class="fa fa-envelope" style="color:#fb7185;"></i> mohitmbhatt22@gmail.com
          </p>
        </div>

        <div class="col-md-2 col-sm-6">
          <h6>Quick Links</h6>
          <ul>
            <li><a href="car-listing.php">Browse Fleet</a></li>
            <li><a href="page.php?type=aboutus">About Us</a></li>
            <li><a href="page.php?type=faqs">FAQs</a></li>
            <li><a href="contact-us.php">Contact Us</a></li>
          </ul>
        </div>

        <div class="col-md-3 col-sm-6">
          <h6>Policies &amp; Portal</h6>
          <ul>
            <li><a href="page.php?type=privacy">Privacy Policy</a></li>
            <li><a href="page.php?type=terms">Terms &amp; Conditions</a></li>
            <li><a href="page.php?type=license">Software License (MIT)</a></li>
            <li><a href="admin/">Admin Console</a></li>
          </ul>
        </div>

        <div class="col-md-3 col-sm-6">
          <h6>Weekend Deals</h6>
          <div class="newsletter-form">
            <form method="post">
              <div class="form-group">
                <input type="email" name="subscriberemail" class="form-control newsletter-input" required placeholder="Enter Email Address" />
              </div>
              <button type="submit" name="emailsubscibe" class="btn btn-block">Subscribe <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
            </form>
            <p class="subscribed-text">*Get festive highway discounts &amp; new EV launch alerts across India.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-md-push-6 text-right">
          <div class="footer_widget">
            <p>Connect with Mohit:</p>
            <ul>
              <li><a href="https://www.linkedin.com/in/mohitmanikbhatt" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn"><i class="fa fa-linkedin-square" aria-hidden="true"></i></a></li>
              <li><a href="https://github.com/mohitmanikbhatt" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub"><i class="fa fa-github-square" aria-hidden="true"></i></a></li>
              <li><a href="https://web.mybharat.gov.in/youth-publicprofile/details/mohitmanikbhatt" target="_blank" rel="noopener noreferrer" aria-label="Portfolio" title="Portfolio"><i class="fa fa-globe" aria-hidden="true"></i></a></li>
              <li><a href="mailto:mohitmbhatt22@gmail.com" aria-label="Email" title="Email"><i class="fa fa-envelope-square" aria-hidden="true"></i></a></li>
            </ul>
          </div>
        </div>
        <div class="col-md-6 col-md-pull-6">
          <p class="copy-right">&copy; <?php echo date('Y'); ?> <strong>Mohit Manik Bhatt</strong> &mdash; Ryde India. Licensed under the <a href="page.php?type=license" style="color:#fb7185; font-weight:700;">MIT License</a>.</p>
        </div>
      </div>
    </div>
  </div>
</footer>
