<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$msg = '';
$error = '';
if (isset($_POST['submit'])) {
    $testimonial = trim($_POST['testimonial'] ?? '');
    $email = $_SESSION['login'];
    if ($testimonial === '') {
        $error = 'Please enter your review before submitting.';
    } else {
        $sql = "INSERT INTO tbltestimonial(UserEmail, Testimonial) VALUES(:email, :testimonial)";
        $query = $dbh->prepare($sql);
        $query->execute(array(':email' => $email, ':testimonial' => $testimonial));
        if ($dbh->lastInsertId()) {
            $msg = 'Thank you! Your review has been submitted for approval.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

$uStmt = $dbh->prepare("SELECT * FROM tblusers WHERE EmailId = :useremail LIMIT 1");
$uStmt->execute(array(':useremail' => $_SESSION['login']));
$user = $uStmt->fetch(PDO::FETCH_OBJ);

$pageTitle = 'Post Testimonial | Ryde India';
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php include('includes/head.php'); ?>
</head>
<body>
<?php include('includes/colorswitcher.php'); ?>
<?php include('includes/header.php'); ?>

<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Post a Testimonial</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Post Testimonial</li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<section class="user_profile inner_pages">
  <div class="container">
    <?php if ($user) { ?>
    <div class="user_profile_info gray-bg padding_4x4_40" style="border-radius:14px;">
      <div class="upload_user_logo"><img src="assets/images/cat-profile.png" alt="User"></div>
      <div class="dealer_info">
        <h5><?php echo e($user->FullName); ?></h5>
        <p><?php echo e($user->City); ?> &bull; <?php echo e($user->Country ?: 'India'); ?></p>
      </div>
    </div>
    <?php } ?>

    <div class="row">
      <div class="col-md-3 col-sm-4">
        <?php include('includes/sidebar.php'); ?>
      <div class="col-md-6 col-sm-8">
        <div class="profile_wrap" style="border-radius:14px;">
          <h5 class="uppercase underline">Share Your Ryde Experience</h5>
          <?php if ($error !== '') { ?><div class="ryde-alert error"><?php echo e($error); ?></div><?php } ?>
          <?php if ($msg !== '') { ?><div class="ryde-alert success"><?php echo e($msg); ?></div><?php } ?>
          <form method="post">
            <div class="form-group">
              <label class="control-label">Your Review / Testimonial</label>
              <textarea class="form-control white_bg" name="testimonial" rows="5" placeholder="Tell fellow travellers about your car condition, pickup speed, and highway trip..." required></textarea>
            </div>
            <div class="form-group">
              <button type="submit" name="submit" class="btn">Submit Review <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/interface.js"></script>
<script src="assets/switcher/js/switcher.js"></script>
</body>
</html>
