<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
}

$msg = '';
$error = '';
if (isset($_POST['submit'])) {
    $current = $_POST['password'] ?? '';
    $newRaw = $_POST['newpassword'] ?? '';
    $confRaw = $_POST['confirmpassword'] ?? '';
    $username = $_SESSION['alogin'];

    if ($newRaw !== $confRaw || strlen($newRaw) < 6) {
        $error = 'New Password and Confirm Password must match and be at least 6 characters.';
    } else {
        $stmt = $dbh->prepare("SELECT id, Password FROM admin WHERE UserName = :username LIMIT 1");
        $stmt->execute(array(':username' => $username));
        $adm = $stmt->fetch(PDO::FETCH_OBJ);
        if ($adm && verifyPasswordAndUpgrade($dbh, 'admin', 'id', $adm->id, $current, $adm->Password)) {
            $newHash = password_hash($newRaw, PASSWORD_DEFAULT);
            $upd = $dbh->prepare("UPDATE admin SET Password = :newpassword WHERE id = :id");
            $upd->execute(array(':newpassword' => $newHash, ':id' => $adm->id));
            $msg = 'Admin password updated securely.';
        } else {
            $error = 'Your current password is not valid.';
        }
    }
}
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
  <title>Ryde India | Admin Change Password</title>
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .errorWrap { padding: 10px; margin: 0 0 20px 0; background: #fff; border-left: 4px solid #dd3d36; box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); }
    .succWrap { padding: 10px; margin: 0 0 20px 0; background: #fff; border-left: 4px solid #5cb85c; box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); }
  </style>
  <script type="text/javascript">
  function valid() {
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
  <?php include('includes/header.php'); ?>
  <div class="ts-main-content">
    <?php include('includes/leftbar.php'); ?>
    <div class="content-wrapper">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <h2 class="page-title">Change Admin Password</h2>
            <div class="row">
              <div class="col-md-8">
                <div class="panel panel-default">
                  <div class="panel-heading">Security Credentials</div>
                  <div class="panel-body">
                    <form method="post" name="chngpwd" class="form-horizontal" onSubmit="return valid();">
                      <?php if ($error) { ?><div class="errorWrap"><strong>ERROR:</strong> <?php echo e($error); ?></div><?php } elseif ($msg) { ?><div class="succWrap"><strong>SUCCESS:</strong> <?php echo e($msg); ?></div><?php } ?>
                      <div class="form-group">
                        <label class="col-sm-4 control-label">Current Password</label>
                        <div class="col-sm-8"><input type="password" class="form-control" name="password" required></div>
                      </div>
                      <div class="hr-dashed"></div>
                      <div class="form-group">
                        <label class="col-sm-4 control-label">New Password</label>
                        <div class="col-sm-8"><input type="password" class="form-control" name="newpassword" minlength="6" required></div>
                      </div>
                      <div class="hr-dashed"></div>
                      <div class="form-group">
                        <label class="col-sm-4 control-label">Confirm Password</label>
                        <div class="col-sm-8"><input type="password" class="form-control" name="confirmpassword" minlength="6" required></div>
                      </div>
                      <div class="hr-dashed"></div>
                      <div class="form-group">
                        <div class="col-sm-8 col-sm-offset-4">
                          <button class="btn btn-primary" name="submit" type="submit">Update Password</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
