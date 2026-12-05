<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
}

$msg = '';
if (isset($_POST['submit'])) {
    $upiId = trim($_POST['upi_id'] ?? '');
    $payeeName = trim($_POST['payee_name'] ?? 'Ryde India');
    $rzpKeyId = trim($_POST['rzp_key_id'] ?? '');
    $rzpKeySecret = trim($_POST['rzp_key_secret'] ?? '');
    $enableUpi = isset($_POST['enable_upi']) ? 1 : 0;
    $enableRzp = isset($_POST['enable_razorpay']) ? 1 : 0;
    $enablePickup = isset($_POST['enable_pickup']) ? 1 : 0;

    $sql = "UPDATE tblpaymentsettings SET
                UpiId = :upi,
                PayeeName = :payee,
                RazorpayKeyId = :rzpid,
                RazorpayKeySecret = :rzpsec,
                EnableUpi = :eupi,
                EnableRazorpay = :erzp,
                EnablePayAtPickup = :epick
            WHERE id = 1";
    $stmt = $dbh->prepare($sql);
    $stmt->execute(array(
        ':upi' => $upiId,
        ':payee' => $payeeName,
        ':rzpid' => $rzpKeyId,
        ':rzpsec' => $rzpKeySecret,
        ':eupi' => $enableUpi,
        ':erzp' => $enableRzp,
        ':epick' => $enablePickup,
    ));
    $msg = "Payment gateway settings updated successfully.";
}

$settings = getPaymentSettings($dbh);
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
  <title>Ryde India | Payment Gateway Settings</title>
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .succWrap { padding: 10px; margin: 0 0 20px 0; background: #fff; border-left: 4px solid #5cb85c; box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); }
  </style>
</head>
<body>
<?php include('includes/header.php'); ?>
<div class="ts-main-content">
  <?php include('includes/leftbar.php'); ?>
  <div class="content-wrapper">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <h2 class="page-title">Payment Gateway Settings (INR ₹)</h2>
          <?php if ($msg) { ?><div class="succWrap"><strong>SUCCESS:</strong> <?php echo e($msg); ?></div><?php } ?>

          <form method="post" class="form-horizontal">
            <div class="panel panel-default">
              <div class="panel-heading">1. Free Direct UPI QR Gateway (0% Transaction Fee)</div>
              <div class="panel-body">
                <p class="text-muted">Enter your real UPI ID (from GPay, PhonePe, Paytm, or BHIM) to generate instant scannable payment QRs on checkout with zero gateway fee.</p>
                <div class="form-group">
                  <label class="col-sm-3 control-label">Merchant / Payee Name</label>
                  <div class="col-sm-6"><input type="text" name="payee_name" class="form-control" value="<?php echo e($settings->PayeeName); ?>" required></div>
                </div>
                <div class="form-group">
                  <label class="col-sm-3 control-label">Your UPI ID (VPA)</label>
                  <div class="col-sm-6"><input type="text" name="upi_id" class="form-control" placeholder="e.g. yourname@okicici or 9458162649@ybl" value="<?php echo e($settings->UpiId); ?>"></div>
                </div>
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-6">
                    <label class="checkbox-inline"><input type="checkbox" name="enable_upi" value="1" <?php echo !empty($settings->EnableUpi) ? 'checked' : ''; ?>> Enable 0%-Fee Direct UPI QR</label>
                    &nbsp;&nbsp;
                    <label class="checkbox-inline"><input type="checkbox" name="enable_pickup" value="1" <?php echo !empty($settings->EnablePayAtPickup) ? 'checked' : ''; ?>> Enable Pay at Pickup</label>
                  </div>
                </div>
              </div>
            </div>

            <div class="panel panel-default">
              <div class="panel-heading">2. Optional Razorpay Checkout (Free Test Mode / Live Cards &amp; Netbanking)</div>
              <div class="panel-body">
                <p class="text-muted">Paste your free Razorpay Test or Live API keys from <code>dashboard.razorpay.com</code> if you also want automated card/netbanking popup checkout.</p>
                <div class="form-group">
                  <label class="col-sm-3 control-label">Razorpay Key ID</label>
                  <div class="col-sm-6"><input type="text" name="rzp_key_id" class="form-control" placeholder="rzp_test_..." value="<?php echo e($settings->RazorpayKeyId); ?>"></div>
                </div>
                <div class="form-group">
                  <label class="col-sm-3 control-label">Razorpay Key Secret</label>
                  <div class="col-sm-6"><input type="password" name="rzp_key_secret" class="form-control" placeholder="Key Secret" value="<?php echo e($settings->RazorpayKeySecret); ?>"></div>
                </div>
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-6">
                    <label class="checkbox-inline"><input type="checkbox" name="enable_razorpay" value="1" <?php echo !empty($settings->EnableRazorpay) ? 'checked' : ''; ?>> Enable Razorpay Checkout</label>
                  </div>
                </div>
                <div class="hr-dashed"></div>
                <div class="form-group">
                  <div class="col-sm-offset-3 col-sm-6">
                    <button type="submit" name="submit" class="btn btn-primary">Save Payment Settings</button>
                  </div>
                </div>
              </div>
            </div>
          </form>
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
