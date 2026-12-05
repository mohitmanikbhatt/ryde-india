<?php
session_start();
include('includes/config.php');

$loginError = '';
if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $plainPassword = $_POST['password'] ?? '';

    $sql = "SELECT id, UserName, Password FROM admin WHERE UserName = :username LIMIT 1";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->execute();
    $admin = $query->fetch(PDO::FETCH_OBJ);

    if ($admin && verifyPasswordAndUpgrade($dbh, 'admin', 'id', $admin->id, $plainPassword, $admin->Password)) {
        session_regenerate_id(true);
        $_SESSION['alogin'] = $admin->UserName;
        header('location:dashboard.php');
        exit;
    } else {
        $loginError = 'Invalid admin username or password.';
    }
}
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
  <title>Ryde India | Admin Console Sign In</title>
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="login-page bk-img" style="background: linear-gradient(135deg, rgba(15,23,42,0.88), rgba(225,29,72,0.75)), url(img/adminlogin.jpg) center/cover no-repeat;">
    <div class="form-content">
      <div class="container">
        <div class="row">
          <div class="col-md-6 col-md-offset-3">
            <h1 class="text-center text-bold text-light mt-4x">RYDE INDIA &bull; Admin</h1>
            <div class="well row pt-2x pb-3x bk-light" style="border-radius:12px;">
              <div class="col-md-8 col-md-offset-2">
                <?php if ($loginError !== '') { ?>
                  <div class="alert alert-danger"><?php echo e($loginError); ?></div>
                <?php } ?>
                <form method="post">
                  <label class="text-uppercase text-sm">Admin Username</label>
                  <input type="text" placeholder="Username" name="username" class="form-control mb" required>
                  <label class="text-uppercase text-sm">Password</label>
                  <input type="password" placeholder="Password" name="password" class="form-control mb" required>
                  <button class="btn btn-primary btn-block" name="login" type="submit">SIGN IN TO DASHBOARD</button>
                </form>
                <p class="text-center text-muted" style="margin-top:14px; font-size:12px;">
                  Demo Admin: <code>admin</code> / <code>Test@12345</code> &bull; <a href="../index.php">Back to Portal</a><br>
                  &copy; <?php echo date('Y'); ?> Mohit Manik Bhatt &bull; All Rights Reserved
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>
</html>
