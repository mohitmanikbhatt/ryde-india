<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$bookingId = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
$useremail = $_SESSION['login'];

$sql = "SELECT bk.*, v.VehiclesTitle, v.PricePerDay, v.Vimage1, v.City AS CarCity, v.SecurityDeposit AS CarDeposit,
               b.BrandName, u.FullName, u.EmailId, u.ContactNo
        FROM tblbooking bk
        JOIN tblvehicles v ON v.id = bk.VehicleId
        JOIN tblbrands b ON b.id = v.VehiclesBrand
        JOIN tblusers u ON u.EmailId = bk.userEmail
        WHERE bk.id = :id AND bk.userEmail = :email
        LIMIT 1";
$stmt = $dbh->prepare($sql);
$stmt->execute(array(':id' => $bookingId, ':email' => $useremail));
$booking = $stmt->fetch(PDO::FETCH_OBJ);

if (!$booking) {
    header('location:my-booking.php');
    exit;
}

$paySettings = getPaymentSettings($dbh);
$totalAmount = !empty($booking->TotalAmount) ? (int)$booking->TotalAmount : (int)$booking->PricePerDay;
$bookingRef = !empty($booking->BookingNumber) ? $booking->BookingNumber : ('RYDE-' . str_pad((string)$booking->id, 4, '0', STR_PAD_LEFT));
$msg = '';
$error = '';

// Handle 0%-Fee UPI UTR submission
if (isset($_POST['submit_utr'])) {
    $utr = strtoupper(trim($_POST['utr_number'] ?? ''));
    if (!preg_match('/^[A-Z0-9]{8,32}$/', $utr)) {
        $error = 'Please enter a valid 12-digit UPI UTR / Transaction Reference ID (alphanumeric, 8–32 chars).';
    } else {
        $upd = $dbh->prepare("UPDATE tblbooking SET PaymentMethod = 'UPI', PaymentStatus = 'UPI Verification Pending', PaymentRef = :ref WHERE id = :id AND userEmail = :email");
        $upd->execute(array(':ref' => $utr, ':id' => $bookingId, ':email' => $useremail));
        $msg = 'Thank you! Your UPI reference (' . $utr . ') has been recorded. Admin will verify and confirm your booking shortly.';
        $stmt->execute(array(':id' => $bookingId, ':email' => $useremail));
        $booking = $stmt->fetch(PDO::FETCH_OBJ);
    }
}

// Handle switch to Pay at Pickup
if (isset($_POST['choose_pickup'])) {
    $upd = $dbh->prepare("UPDATE tblbooking SET PaymentMethod = 'Pay at Pickup', PaymentStatus = 'Pay at Pickup' WHERE id = :id AND userEmail = :email AND PaymentStatus != 'Paid Online'");
    $upd->execute(array(':id' => $bookingId, ':email' => $useremail));
    $msg = 'Payment mode updated to Pay at Pickup.';
    $stmt->execute(array(':id' => $bookingId, ':email' => $useremail));
    $booking = $stmt->fetch(PDO::FETCH_OBJ);
}

// Handle Razorpay server-side signature verification
if (isset($_POST['razorpay_payment_id'], $_POST['razorpay_order_id'], $_POST['razorpay_signature'])) {
    $rzpPayId = trim($_POST['razorpay_payment_id']);
    $rzpOrderId = trim($_POST['razorpay_order_id']);
    $rzpSig = trim($_POST['razorpay_signature']);
    $secret = trim((string)$paySettings->RazorpayKeySecret);

    if ($secret !== '' && hash_equals(hash_hmac('sha256', $rzpOrderId . '|' . $rzpPayId, $secret), $rzpSig)) {
        $upd = $dbh->prepare("UPDATE tblbooking SET PaymentMethod = 'Razorpay', PaymentStatus = 'Paid Online', PaymentRef = :ref, Status = 1 WHERE id = :id AND userEmail = :email");
        $upd->execute(array(':ref' => $rzpPayId, ':id' => $bookingId, ':email' => $useremail));
        $msg = 'Payment verified & booking confirmed! Payment ID: ' . $rzpPayId;
        $stmt->execute(array(':id' => $bookingId, ':email' => $useremail));
        $booking = $stmt->fetch(PDO::FETCH_OBJ);
    } else {
        $error = 'Payment signature verification failed. Please contact support with your Payment ID.';
    }
}

// Prepare Razorpay Order if Razorpay is enabled & unpaid
$rzpOrderId = '';
$rzpError = '';
$canRazorpay = !empty($paySettings->EnableRazorpay) && !empty($paySettings->RazorpayKeyId) && !empty($paySettings->RazorpayKeySecret) && ($booking->PaymentStatus !== 'Paid Online');
if ($canRazorpay && function_exists('curl_init')) {
    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt_array($ch, array(
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_USERPWD => $paySettings->RazorpayKeyId . ':' . $paySettings->RazorpayKeySecret,
        CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
        CURLOPT_POSTFIELDS => json_encode(array(
            'amount' => $totalAmount * 100,
            'currency' => 'INR',
            'receipt' => $bookingRef,
            'payment_capture' => 1,
        )),
        CURLOPT_TIMEOUT => 10,
    ));
    $resp = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($httpCode >= 200 && $httpCode < 300 && $resp) {
        $orderData = json_decode($resp, true);
        if (!empty($orderData['id'])) {
            $rzpOrderId = $orderData['id'];
        }
    } else {
        $rzpError = 'Razorpay order could not be created right now. You can use 0%-fee UPI QR below.';
    }
}

$upiId = trim((string)$paySettings->UpiId);
$payeeName = trim((string)($paySettings->PayeeName ?: 'Ryde India'));
$upiUri = '';
if ($upiId !== '') {
    $upiUri = 'upi://pay?pa=' . rawurlencode($upiId)
        . '&pn=' . rawurlencode($payeeName)
        . '&am=' . number_format($totalAmount, 2, '.', '')
        . '&cu=INR'
        . '&tn=' . rawurlencode('Ryde Booking ' . $bookingRef);
}

$pageTitle = 'Complete Payment (' . $bookingRef . ') | Ryde India';
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php include('includes/head.php'); ?>
<style>
  .ryde-pay-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.10);
    margin-bottom: 24px;
  }
  .ryde-qr-wrap {
    display: inline-flex;
    padding: 16px;
    background: #ffffff;
    border: 2px dashed #cbd5e1;
    border-radius: 14px;
    margin: 14px auto;
  }
</style>
</head>
<body>
<?php include('includes/colorswitcher.php'); ?>
<?php include('includes/header.php'); ?>

<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Checkout &amp; Payment</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li><a href="my-booking.php">My Bookings</a></li>
        <li>Payment</li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<section class="ryde-section-pad ryde-bg-light">
  <div class="container">
    <?php if ($error !== '') { ?><div class="ryde-alert error"><i class="fa fa-exclamation-circle"></i> <?php echo e($error); ?></div><?php } ?>
    <?php if ($msg !== '') { ?><div class="ryde-alert success"><i class="fa fa-check-circle"></i> <?php echo e($msg); ?></div><?php } ?>

    <div class="row">
      <div class="col-md-7">
        <div class="ryde-pay-card">
          <?php if ($booking->PaymentStatus === 'Paid Online') { ?>
            <div class="text-center" style="padding:20px 10px;">
              <i class="fa fa-check-circle" style="font-size:52px; color:#059669; margin-bottom:12px;"></i>
              <h3 style="margin-bottom:8px;">Payment Received!</h3>
              <p style="color:#475569;">
                Your payment of <strong><?php echo formatINR($totalAmount); ?></strong> via <strong><?php echo e($booking->PaymentMethod); ?></strong> is confirmed.
                <?php if (!empty($booking->PaymentRef)) { ?><br>Transaction Ref: <code><?php echo e($booking->PaymentRef); ?></code><?php } ?>
              </p>
              <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-top:20px;">
                <a href="booking-invoice.php?id=<?php echo (int)$booking->id; ?>" class="btn"><i class="fa fa-file-text-o"></i> View / Print GST Invoice</a>
                <a href="my-booking.php" class="btn outline">Go to My Bookings</a>
              </div>
            </div>
          <?php } else { ?>
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:16px;">
              <div>
                <span class="ryde-section-eyebrow" style="margin-bottom:4px;">0% Gateway Fee &bull; Instant Indian Payments</span>
                <h3 style="margin:0;">Pay <?php echo formatINR($totalAmount); ?></h3>
              </div>
              <span class="ryde-status <?php echo $booking->PaymentStatus === 'UPI Verification Pending' ? 'pending' : 'confirmed'; ?>">
                <?php echo e($booking->PaymentStatus ?: 'Pay at Pickup'); ?>
              </span>
            </div>

            <?php if (!empty($paySettings->EnableUpi)) { ?>
              <div style="border:1px solid #e2e8f0; border-radius:14px; padding:22px; background:#f8fafc; margin-bottom:20px;">
                <h4 style="font-size:17px; margin-bottom:6px;"><i class="fa fa-qrcode" style="color:#e11d48;"></i> Pay via UPI QR (GPay / PhonePe / Paytm / BHIM)</h4>
                <p style="font-size:13px; color:#64748b; margin-bottom:12px;">Scan the QR code below or tap Open UPI App on mobile. Zero convenience fee.</p>

                <?php if ($upiId !== '') { ?>
                  <div class="text-center">
                    <div class="ryde-qr-wrap">
                      <div id="rydeUpiQr"></div>
                    </div>
                    <div style="margin-bottom:12px;">
                      <span style="font-size:13px; color:#475569;">UPI ID: <strong id="upiIdText"><?php echo e($upiId); ?></strong></span>
                      <button type="button" onclick="copyUpiId()" class="btn outline ryde-btn-sm" style="padding:3px 10px !important; font-size:11.5px !important; margin-left:8px;">Copy</button>
                    </div>
                    <div style="margin-bottom:16px;">
                      <a href="<?php echo e($upiUri); ?>" class="btn ryde-btn-sm"><i class="fa fa-mobile"></i> Open GPay / PhonePe / UPI App</a>
                    </div>
                  </div>
                <?php } else { ?>
                  <div class="ryde-alert error" style="margin-bottom:14px;">
                    <strong>UPI ID not configured yet.</strong> Admin can add a real UPI ID under <em>Admin &rarr; Payment Settings</em> to generate a live scannable QR code.
                  </div>
                <?php } ?>

                <form method="post" style="border-top:1px dashed #cbd5e1; padding-top:14px; margin-top:10px;">
                  <div class="form-group">
                    <label style="font-size:12px; font-weight:700; color:#1e293b;">Already paid via UPI? Enter 12-Digit UTR / Transaction Reference ID:</label>
                    <div class="input-group">
                      <input type="text" name="utr_number" class="form-control" placeholder="e.g. 432198765432" value="<?php echo e($booking->PaymentRef ?? ''); ?>" minlength="8" maxlength="32" required>
                      <span class="input-group-btn">
                        <button type="submit" name="submit_utr" class="btn ryde-btn-sm" style="height:34px; border-radius:0 8px 8px 0;">Submit UTR</button>
                      </span>
                    </div>
                  </div>
                </form>
              </div>
            <?php } ?>

            <?php if ($canRazorpay) { ?>
              <div style="border:1px solid #e2e8f0; border-radius:14px; padding:20px; background:#ffffff; margin-bottom:20px;">
                <h4 style="font-size:17px; margin-bottom:6px;"><i class="fa fa-credit-card" style="color:#059669;"></i> Instant Card / Netbanking / UPI (Razorpay)</h4>
                <?php if ($rzpOrderId !== '') { ?>
                  <p style="font-size:13px; color:#64748b; margin-bottom:12px;">Instant automated confirmation via Razorpay Checkout.</p>
                  <button type="button" id="rzpPayBtn" class="btn btn-block"><i class="fa fa-lock"></i> Pay <?php echo formatINR($totalAmount); ?> Securely via Razorpay</button>
                <?php } else { ?>
                  <p style="font-size:13px; color:#b45309; margin:0;"><?php echo e($rzpError ?: 'Configure valid Razorpay keys in Admin.'); ?></p>
                <?php } ?>
              </div>
            <?php } ?>

            <?php if (!empty($paySettings->EnablePayAtPickup)) { ?>
              <form method="post" class="text-right">
                <button type="submit" name="choose_pickup" class="btn outline ryde-btn-sm">Prefer Pay at Vehicle Pickup</button>
              </form>
            <?php } ?>
          <?php } ?>
        </div>
      </div>

      <div class="col-md-5">
        <div class="ryde-pay-card">
          <h4 style="margin-bottom:14px;">Booking Summary</h4>
          <div style="display:flex; gap:14px; align-items:center; margin-bottom:16px;">
            <img src="<?php echo e(getVehicleImagePath($booking->Vimage1)); ?>" alt="<?php echo e($booking->VehiclesTitle); ?>" style="width:110px; height:78px; object-fit:cover; border-radius:10px;">
            <div>
              <div class="ryde-car-brand"><?php echo e($booking->BrandName); ?></div>
              <strong style="font-size:16px; color:#0f172a;"><?php echo e($booking->VehiclesTitle); ?></strong><br>
              <span style="font-size:12.5px; color:#64748b;">Ref: <strong><?php echo e($bookingRef); ?></strong></span>
            </div>
          </div>

          <div class="ryde-fare-box" style="margin-bottom:12px;">
            <div class="ryde-fare-row"><span>Pickup Hub</span><strong><?php echo e($booking->PickupLocation ?: $booking->CarCity); ?></strong></div>
            <div class="ryde-fare-row"><span>Trip Dates</span><strong><?php echo e($booking->FromDate); ?> to <?php echo e($booking->ToDate); ?></strong></div>
            <div class="ryde-fare-row"><span>Duration &amp; Mode</span><strong><?php echo (int)($booking->TotalDays ?: 1); ?> day(s) &bull; <?php echo e($booking->RentalType ?: 'Self-Drive'); ?></strong></div>
            <div class="ryde-fare-row"><span>Included GST (5%)</span><strong><?php echo formatINR($booking->GSTAmount); ?></strong></div>
            <div class="ryde-fare-total">
              <span>Amount Payable</span>
              <span style="color:#e11d48;"><?php echo formatINR($totalAmount); ?></span>
            </div>
            <div class="ryde-deposit-note">
              Refundable Security Deposit at pickup: <strong><?php echo formatINR($booking->SecurityDeposit); ?></strong>
            </div>
          </div>
          <a href="booking-invoice.php?id=<?php echo (int)$booking->id; ?>" class="btn outline btn-block ryde-btn-sm"><i class="fa fa-file-text-o"></i> Preview GST Invoice</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if ($canRazorpay && $rzpOrderId !== '') { ?>
<form id="rzpVerifyForm" method="post" style="display:none;">
  <input type="hidden" name="razorpay_payment_id" id="rzp_payment_id">
  <input type="hidden" name="razorpay_order_id" id="rzp_order_id">
  <input type="hidden" name="razorpay_signature" id="rzp_signature">
</form>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('rzpPayBtn').addEventListener('click', function() {
  var rzp = new Razorpay({
    key: <?php echo json_encode($paySettings->RazorpayKeyId); ?>,
    amount: <?php echo (int)($totalAmount * 100); ?>,
    currency: 'INR',
    name: <?php echo json_encode($payeeName); ?>,
    description: <?php echo json_encode('Car Rental Booking ' . $bookingRef); ?>,
    order_id: <?php echo json_encode($rzpOrderId); ?>,
    prefill: {
      name: <?php echo json_encode($booking->FullName); ?>,
      email: <?php echo json_encode($booking->EmailId); ?>,
      contact: <?php echo json_encode($booking->ContactNo); ?>
    },
    theme: { color: '#e11d48' },
    handler: function(response) {
      document.getElementById('rzp_payment_id').value = response.razorpay_payment_id;
      document.getElementById('rzp_order_id').value = response.razorpay_order_id;
      document.getElementById('rzp_signature').value = response.razorpay_signature;
      document.getElementById('rzpVerifyForm').submit();
    }
  });
  rzp.open();
});
</script>
<?php } ?>

<?php if ($upiUri !== '') { ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var el = document.getElementById('rydeUpiQr');
  if (el && typeof QRCode !== 'undefined') {
    new QRCode(el, {
      text: <?php echo json_encode($upiUri); ?>,
      width: 190,
      height: 190,
      colorDark: '#0f172a',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.M
    });
  }
});
function copyUpiId() {
  var txt = document.getElementById('upiIdText').textContent;
  if (navigator.clipboard) {
    navigator.clipboard.writeText(txt).then(function() { alert('Copied UPI ID: ' + txt); });
  }
}
</script>
<?php } ?>

<?php include('includes/footer.php'); ?>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/interface.js"></script>
<script src="assets/switcher/js/switcher.js"></script>
</body>
</html>
