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
$email = $_SESSION['login'];

if (isset($_POST['update'])) {
    $current = $_POST['password'] ?? '';
    $newRaw = $_POST['newpassword'] ?? '';
    $confRaw = $_POST['confirmpassword'] ?? '';

    if ($newRaw !== $confRaw || strlen($newRaw) < 6) {
        $error = 'New Password and Confirm Password must match and be at least 6 characters.';
    } else {
        $stmt = $dbh->prepare("SELECT id, Password FROM tblusers WHERE EmailId = :email LIMIT 1");
        $stmt->execute(array(':email' => $email));
        $u = $stmt->fetch(PDO::FETCH_OBJ);
        if ($u && verifyPasswordAndUpgrade($dbh, 'tblusers', 'id', $u->id, $current, $u->Password)) {
            $newHash = password_hash($newRaw, PASSWORD_DEFAULT);
            $upd = $dbh->prepare("UPDATE tblusers SET Password = :newpassword WHERE id = :id");
            $upd->execute(array(':newpassword' => $newHash, ':id' => $u->id));
            $msg = 'Your password has been updated securely.';
        } else {
            $error = 'Your current password is incorrect.';
        }
    }
}

$uStmt = $dbh->prepare("SELECT * FROM tblusers WHERE EmailId = :useremail LIMIT 1");
$uStmt->execute(array(':useremail' => $email));
$user = $uStmt->fetch(PDO::FETCH_OBJ);

$pageTitle = 'Update Password | Ryde India';
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php include('includes/head.php'); ?>
<script type="text/javascript">
function validPwdForm() {
  if (document.chngpwd.newpassword.value !== document.chngpwd.confirmpassword.value) {
    alert("New Password and Confirm Password do not match.");
    document.chngpwd.confirmpassword.focus();
    return false;
  }
  return true;
}
</script>
</head>
<body>
<?php include('includes/colorswitcher.php'); ?>
<?php include('includes/header.php'); ?>

<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Update Password</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Update Password</li>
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
          <form name="chngpwd" method="post" onSubmit="return validPwdForm();">
            <h5 class="uppercase underline">Change Account Password</h5>
            <?php if ($error !== '') { ?><div class="ryde-alert error"><?php echo e($error); ?></div><?php } ?>
            <?php if ($msg !== '') { ?><div class="ryde-alert success"><?php echo e($msg); ?></div><?php } ?>
            <div class="form-group">
              <label class="control-label">Current Password</label>
              <input class="form-control white_bg" id="password" name="password" type="password" required>
            </div>
            <div class="form-group">
              <label class="control-label">New Password (min 6 characters)</label>
              <input class="form-control white_bg" id="newpassword" type="password" name="newpassword" minlength="6" required>
            </div>
            <div class="form-group">
              <label class="control-label">Confirm New Password</label>
              <input class="form-control white_bg" id="confirmpassword" type="password" name="confirmpassword" minlength="6" required>
            </div>
            <div class="form-group">
              <input type="submit" value="Update Password" name="update" id="submit" class="btn btn-block">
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
