<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$useremail = $_SESSION['login'];
$uStmt = $dbh->prepare("SELECT * FROM tblusers WHERE EmailId = :useremail LIMIT 1");
$uStmt->execute(array(':useremail' => $useremail));
$user = $uStmt->fetch(PDO::FETCH_OBJ);

$pageTitle = 'My Testimonials | Ryde India';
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
        <h1>My Testimonials</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>My Testimonials</li>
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
      <div class="col-md-9 col-sm-8">
        <div class="profile_wrap" style="border-radius:14px;">
          <h5 class="uppercase underline">My Submitted Reviews</h5>
          <div class="my_vehicles_list">
            <ul class="vehicle_listing">
              <?php
              $tStmt = $dbh->prepare("SELECT * FROM tbltestimonial WHERE UserEmail = :useremail ORDER BY id DESC");
              $tStmt->execute(array(':useremail' => $useremail));
              $items = $tStmt->fetchAll(PDO::FETCH_OBJ);
              if (count($items) > 0) {
                  foreach ($items as $item) {
              ?>
              <li style="border:1px solid #e2e8f0; border-radius:10px; padding:16px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:flex-start; gap:16px;">
                <div>
                  <p style="margin-bottom:6px; color:#1e293b;"><?php echo e($item->Testimonial); ?></p>
                  <p style="margin:0; font-size:12px; color:#64748b;"><b>Posted:</b> <?php echo e(date('d M Y', strtotime($item->PostingDate))); ?></p>
                </div>
                <div>
                  <?php if ((int)$item->status === 1) { ?>
                    <span class="ryde-status confirmed">Published</span>
                  <?php } else { ?>
                    <span class="ryde-status pending">Pending Approval</span>
                  <?php } ?>
                </div>
              </li>
              <?php }
              } else { ?>
                <li style="padding:24px; text-align:center; border:1px dashed #cbd5e1; border-radius:10px;">
                  You haven't posted any reviews yet. <a href="post-testimonial.php">Write your first review</a>.
                </li>
              <?php } ?>
            </ul>
          </div>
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
