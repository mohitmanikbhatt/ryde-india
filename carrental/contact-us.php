<?php
session_start();
error_reporting(0);
include('includes/config.php');

$msg = '';
$error = '';
if (isset($_POST['send'])) {
    $name = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contactno = trim($_POST['contactno'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        $error = 'Please fill in all required fields with a valid email address.';
    } else {
        $sql = "INSERT INTO tblcontactusquery(name, EmailId, ContactNumber, Message) VALUES(:name, :email, :contactno, :message)";
        $query = $dbh->prepare($sql);
        $query->execute(array(
            ':name' => $name,
            ':email' => $email,
            ':contactno' => $contactno,
            ':message' => $message,
        ));
        if ($dbh->lastInsertId()) {
            $msg = 'Query sent successfully! Our India support desk will contact you shortly.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

$cInfo = $dbh->query("SELECT Address, EmailId, ContactNo FROM tblcontactusinfo LIMIT 1")->fetch(PDO::FETCH_OBJ);
$pageTitle = 'Contact Us | Ryde India';
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php include('includes/head.php'); ?>
</head>
<body>
<?php include('includes/colorswitcher.php'); ?>
<?php include('includes/header.php'); ?>

<section class="page-header contactus_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Contact Ryde India</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Contact Us</li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<section class="contact_us section-padding">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h3>Get in Touch With Us</h3>
        <?php if ($error !== '') { ?><div class="ryde-alert error"><?php echo e($error); ?></div><?php } ?>
        <?php if ($msg !== '') { ?><div class="ryde-alert success"><?php echo e($msg); ?></div><?php } ?>
        <div class="contact_form gray-bg" style="border-radius:14px; padding:26px;">
          <form method="post">
            <div class="form-group">
              <label class="control-label">Full Name <span>*</span></label>
              <input type="text" name="fullname" class="form-control white_bg" id="fullname" required>
            </div>
            <div class="form-group">
              <label class="control-label">Email Address <span>*</span></label>
              <input type="email" name="email" class="form-control white_bg" id="emailaddress" required>
            </div>
            <div class="form-group">
              <label class="control-label">Mobile Number <span>*</span></label>
              <input type="text" name="contactno" class="form-control white_bg" id="phonenumber" placeholder="e.g. 9876543210" required>
            </div>
            <div class="form-group">
              <label class="control-label">Message / Corporate Enquiry <span>*</span></label>
              <textarea class="form-control white_bg" name="message" rows="4" required></textarea>
            </div>
            <div class="form-group">
              <button class="btn" type="submit" name="send">Send Message <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-md-6">
        <h3>Contact &amp; Owner Details</h3>
        <div class="contact_detail" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:28px;">
          <div style="margin-bottom:16px;">
            <span class="ryde-section-eyebrow" style="margin-bottom:4px;">Project Owner &amp; Web Developer</span>
            <h4 style="margin:2px 0 4px; font-weight:800;">Mohit Manik Bhatt</h4>
            <p style="font-size:13px; color:#64748b; margin:0;">MCA Student &bull; Full-Stack Web Developer</p>
          </div>
          <?php if ($cInfo) { ?>
          <ul>
            <li>
              <div class="icon_wrap"><i class="fa fa-map-marker" aria-hidden="true"></i></div>
              <div class="contact_info_m"><?php echo e($cInfo->Address); ?></div>
            </li>
            <li>
              <div class="icon_wrap"><i class="fa fa-phone" aria-hidden="true"></i></div>
              <div class="contact_info_m"><a href="tel:<?php echo e(preg_replace('/\s+/', '', $cInfo->ContactNo)); ?>"><?php echo e($cInfo->ContactNo); ?></a></div>
            </li>
            <li>
              <div class="icon_wrap"><i class="fa fa-envelope-o" aria-hidden="true"></i></div>
              <div class="contact_info_m"><a href="mailto:<?php echo e($cInfo->EmailId); ?>"><?php echo e($cInfo->EmailId); ?></a></div>
            </li>
          </ul>
          <?php } ?>
          <hr>
          <div style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
            <a href="https://www.linkedin.com/in/mohitmanikbhatt" target="_blank" rel="noopener noreferrer" class="btn outline ryde-btn-sm">
              <i class="fa fa-linkedin"></i> LinkedIn
            </a>
            <a href="https://github.com/mohitmanikbhatt" target="_blank" rel="noopener noreferrer" class="btn outline ryde-btn-sm">
              <i class="fa fa-github"></i> GitHub
            </a>
            <a href="https://web.mybharat.gov.in/youth-publicprofile/details/mohitmanikbhatt" target="_blank" rel="noopener noreferrer" class="btn outline ryde-btn-sm">
              <i class="fa fa-globe"></i> Portfolio
            </a>
          </div>
          <p style="font-size:13px; color:#475569; margin:0;">
            <strong>24x7 Roadside Assistance &amp; Airport Hubs:</strong> Haldwani, Delhi NCR (DEL), Bengaluru (BLR), Mumbai (BOM), Hyderabad (HYD), Goa (GOI), Pune, Chennai, Jaipur, Chandigarh &amp; Kochi.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
<div id="back-top" class="back-top"><a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i></a></div>
<?php include('includes/login.php'); ?>
<?php include('includes/registration.php'); ?>
<?php include('includes/forgotpassword.php'); ?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/interface.js"></script>
<script src="assets/switcher/js/switcher.js"></script>
</body>
</html>
