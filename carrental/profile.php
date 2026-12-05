<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$msg = '';
if (isset($_POST['updateprofile'])) {
    $name = trim($_POST['fullname'] ?? '');
    $mobileno = trim($_POST['mobilenumber'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $country = trim($_POST['country'] ?? 'India');
    $dlno = trim($_POST['dlno'] ?? '');
    $email = $_SESSION['login'];

    $sql = "UPDATE tblusers SET FullName=:name, ContactNo=:mobileno, dob=:dob, Address=:address, City=:city, State=:state, Country=:country, DrivingLicenseNo=:dlno WHERE EmailId=:email";
    $query = $dbh->prepare($sql);
    $query->execute(array(
        ':name' => $name,
        ':mobileno' => $mobileno,
        ':dob' => $dob,
        ':address' => $address,
        ':city' => $city,
        ':state' => $state,
        ':country' => $country,
        ':dlno' => $dlno,
        ':email' => $email,
    ));
    $_SESSION['fname'] = $name;
    $msg = "Profile & KYC details updated successfully.";
}

$useremail = $_SESSION['login'];
$stmt = $dbh->prepare("SELECT * FROM tblusers WHERE EmailId = :useremail LIMIT 1");
$stmt->execute(array(':useremail' => $useremail));
$user = $stmt->fetch(PDO::FETCH_OBJ);

$pageTitle = 'Profile & KYC Settings | Ryde India';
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
        <h1>Profile &amp; KYC Settings</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Profile</li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<section class="user_profile inner_pages">
  <div class="container">
    <?php if ($user) { ?>
    <div class="user_profile_info gray-bg padding_4x4_40" style="border-radius:14px;">
      <div class="upload_user_logo"><img src="assets/images/cat-profile.png" alt="Profile"></div>
      <div class="dealer_info">
        <h5><?php echo e($user->FullName); ?></h5>
        <p><?php echo e($user->Address); ?><br>
          <?php echo e(trim(($user->City ?? '') . ($user->State ? ', ' . $user->State : '') . ($user->Country ? ' - ' . $user->Country : ''))); ?></p>
      </div>
    </div>

    <div class="row">
      <div class="col-md-3 col-sm-4">
        <?php include('includes/sidebar.php'); ?>
      <div class="col-md-9 col-sm-8">
        <div class="profile_wrap" style="border-radius:14px;">
          <h5 class="uppercase underline">General &amp; Driving License KYC</h5>
          <?php if ($msg !== '') { ?><div class="ryde-alert success"><?php echo e($msg); ?></div><?php } ?>
          <form method="post">
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label">Full Name</label>
                  <input class="form-control white_bg" name="fullname" value="<?php echo e($user->FullName); ?>" type="text" required>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label">Email Address</label>
                  <input class="form-control white_bg" value="<?php echo e($user->EmailId); ?>" type="email" readonly>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label">Mobile Number (10 digits)</label>
                  <input class="form-control white_bg" name="mobilenumber" value="<?php echo e($user->ContactNo); ?>" type="text" required>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label">Indian Driving License Number (KYC)</label>
                  <input class="form-control white_bg" name="dlno" value="<?php echo e($user->DrivingLicenseNo); ?>" placeholder="e.g. KA01-20160048291" type="text">
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label class="control-label">Date of Birth</label>
                  <input class="form-control white_bg" value="<?php echo e($user->dob); ?>" name="dob" placeholder="dd/mm/yyyy" type="text">
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label class="control-label">City</label>
                  <input class="form-control white_bg" name="city" value="<?php echo e($user->City); ?>" type="text">
                </div>
              </div>
              <div class="col-sm-4">
                <div class="form-group">
                  <label class="control-label">State</label>
                  <input class="form-control white_bg" name="state" value="<?php echo e($user->State); ?>" placeholder="e.g. Karnataka" type="text">
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label class="control-label">Country</label>
                  <input class="form-control white_bg" name="country" value="<?php echo e($user->Country ?: 'India'); ?>" type="text">
                </div>
              </div>
              <div class="col-sm-12">
                <div class="form-group">
                  <label class="control-label">Residential Address</label>
                  <textarea class="form-control white_bg" name="address" rows="3"><?php echo e($user->Address); ?></textarea>
                </div>
              </div>
            </div>
            <div class="form-group">
              <button type="submit" name="updateprofile" class="btn">Save Profile &amp; KYC <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/interface.js"></script>
<script src="assets/switcher/js/switcher.js"></script>
</body>
</html>
