<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$useremail = $_SESSION['login'];
$msg = '';
$error = '';

if (isset($_POST['cancel_booking_id'])) {
    $bid = intval($_POST['cancel_booking_id']);
    $upd = $dbh->prepare("UPDATE tblbooking SET Status = 2 WHERE id = :bid AND userEmail = :email AND Status IN (0, 1)");
    $upd->execute(array(':bid' => $bid, ':email' => $useremail));
    if ($upd->rowCount() > 0) {
        $msg = 'Booking cancelled successfully.';
    } else {
        $error = 'Unable to cancel this booking.';
    }
}

$uStmt = $dbh->prepare("SELECT * FROM tblusers WHERE EmailId = :useremail LIMIT 1");
$uStmt->execute(array(':useremail' => $useremail));
$userRow = $uStmt->fetch(PDO::FETCH_OBJ);

$pageTitle = 'My Bookings & Invoices | Ryde India';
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
        <h1>My Bookings &amp; Invoices</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>My Bookings</li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<section class="user_profile inner_pages">
  <div class="container">
    <?php if ($userRow) { ?>
    <div class="user_profile_info gray-bg padding_4x4_40" style="border-radius:14px;">
      <div class="upload_user_logo"><img src="assets/images/cat-profile.png" alt="User"></div>
      <div class="dealer_info">
        <h5><?php echo e($userRow->FullName); ?></h5>
        <p>
          <?php echo e($userRow->Address ?: 'Address not updated'); ?><br>
          <?php echo e(trim(($userRow->City ?? '') . ($userRow->State ? ', ' . $userRow->State : '') . ($userRow->Country ? ' - ' . $userRow->Country : ''))); ?>
          <?php if (!empty($userRow->DrivingLicenseNo)) { ?>
            <br><span style="color:#059669; font-weight:700;">DL Verified: <?php echo e($userRow->DrivingLicenseNo); ?></span>
          <?php } ?>
        </p>
      </div>
    </div>
    <?php } ?>

    <div class="row">
      <div class="col-md-3 col-sm-4">
        <?php include('includes/sidebar.php'); ?>
      <div class="col-md-9 col-sm-8">
        <div class="profile_wrap" style="border-radius:14px;">
          <h5 class="uppercase underline">My Bookings</h5>

          <?php if ($error !== '') { ?><div class="ryde-alert error"><?php echo e($error); ?></div><?php } ?>
          <?php if ($msg !== '') { ?><div class="ryde-alert success"><?php echo e($msg); ?></div><?php } ?>

          <div class="my_vehicles_list">
            <ul class="vehicle_listing">
              <?php
              $sql = "SELECT v.Vimage1, v.VehiclesTitle, v.id AS vid, v.PricePerDay, v.City AS CarCity, v.SecurityDeposit AS CarDeposit,
                             b.BrandName, bk.*
                      FROM tblbooking bk
                      JOIN tblvehicles v ON bk.VehicleId = v.id
                      JOIN tblbrands b ON b.id = v.VehiclesBrand
                      WHERE bk.userEmail = :useremail
                      ORDER BY bk.id DESC";
              $query = $dbh->prepare($sql);
              $query->execute(array(':useremail' => $useremail));
              $bookings = $query->fetchAll(PDO::FETCH_OBJ);

              if (count($bookings) > 0) {
                  foreach ($bookings as $bk) {
                      $days = !empty($bk->TotalDays) ? (int)$bk->TotalDays : 1;
                      $totalAmt = !empty($bk->TotalAmount) ? (int)$bk->TotalAmount : ((int)$bk->PricePerDay * $days);
                      $ref = !empty($bk->BookingNumber) ? $bk->BookingNumber : ('RYDE-' . str_pad((string)$bk->id, 4, '0', STR_PAD_LEFT));
                      $rentalType = !empty($bk->RentalType) ? $bk->RentalType : 'Self-Drive';
                      $pickupLoc = !empty($bk->PickupLocation) ? $bk->PickupLocation : ($bk->CarCity ?: 'Bengaluru');
              ?>
              <li style="border:1px solid #e2e8f0; border-radius:12px; padding:18px; margin-bottom:16px; background:#fff;">
                <div class="row" style="display:flex; flex-wrap:wrap; align-items:center;">
                  <div class="col-sm-3">
                    <a href="vehical-details.php?vhid=<?php echo (int)$bk->vid; ?>">
                      <img src="<?php echo e(getVehicleImagePath($bk->Vimage1)); ?>" alt="<?php echo e($bk->VehiclesTitle); ?>" style="width:100%; height:110px; object-fit:cover; border-radius:8px;">
                    </a>
                  </div>
                  <div class="col-sm-6">
                    <div style="font-size:11.5px; font-weight:800; color:#e11d48; text-transform:uppercase; margin-bottom:2px;">
                      Ref: <?php echo e($ref); ?> &bull; <?php echo e($rentalType); ?>
                    </div>
                    <h6 style="margin:0 0 6px;">
                      <a href="vehical-details.php?vhid=<?php echo (int)$bk->vid; ?>" style="color:#0f172a; font-weight:800;">
                        <?php echo e($bk->BrandName . ' ' . $bk->VehiclesTitle); ?>
                      </a>
                    </h6>
                    <p style="font-size:13px; color:#475569; margin-bottom:4px;">
                      <b>Dates:</b> <?php echo e($bk->FromDate); ?> to <?php echo e($bk->ToDate); ?> (<?php echo $days; ?> day<?php echo $days > 1 ? 's' : ''; ?>)
                    </p>
                    <p style="font-size:13px; color:#475569; margin-bottom:4px;">
                      <b>Hub:</b> <?php echo e($pickupLoc); ?> &bull; <b>Total:</b> <strong style="color:#0f172a;"><?php echo formatINR($totalAmt); ?></strong>
                    </p>
                    <p style="font-size:12.5px; color:#475569; margin-bottom:4px;">
                      <b>Payment:</b> <?php echo e($bk->PaymentStatus ?: 'Pay at Pickup'); ?>
                      <?php if (!empty($bk->PaymentRef)) { ?> (Ref: <code><?php echo e($bk->PaymentRef); ?></code>)<?php } ?>
                    </p>
                    <?php if (!empty($bk->message)) { ?>
                      <p style="font-size:12.5px; color:#64748b; margin-bottom:0;"><b>Notes:</b> <?php echo e($bk->message); ?></p>
                    <?php } ?>
                  </div>
                  <div class="col-sm-3 text-right" style="margin-top:10px;">
                    <?php if ((int)$bk->Status === 1) { ?>
                      <span class="ryde-status confirmed">Confirmed</span>
                    <?php } elseif ((int)$bk->Status === 2) { ?>
                      <span class="ryde-status cancelled">Cancelled</span>
                    <?php } else { ?>
                      <span class="ryde-status pending">Pending Approval</span>
                    <?php } ?>

                    <?php if ((int)$bk->Status !== 2 && ($bk->PaymentStatus ?? '') !== 'Paid Online') { ?>
                      <div style="margin-top:8px;">
                        <a href="payment.php?booking_id=<?php echo (int)$bk->id; ?>" class="btn ryde-btn-sm" style="padding:5px 12px !important; font-size:12px !important;">
                          <i class="fa fa-qrcode"></i> Pay Now (UPI)
                        </a>
                      </div>
                    <?php } ?>

                    <div style="margin-top:8px;">
                      <a href="booking-invoice.php?id=<?php echo (int)$bk->id; ?>" class="btn outline ryde-btn-sm" style="padding:5px 12px !important; font-size:12px !important;">
                        <i class="fa fa-file-text-o"></i> GST Invoice
                      </a>
                    </div>
                    <?php if ((int)$bk->Status !== 2) { ?>
                      <form method="post" style="margin-top:6px;" onsubmit="return confirm('Cancel booking <?php echo e($ref); ?>?');">
                        <input type="hidden" name="cancel_booking_id" value="<?php echo (int)$bk->id; ?>">
                        <button type="submit" class="btn-link" style="color:#dc2626; font-size:12px; font-weight:700; padding:0; border:0; background:none;">Cancel Booking</button>
                      </form>
                    <?php } ?>
                  </div>
                </div>
              </li>
              <?php }
              } else { ?>
                <li style="text-align:center; padding:32px; border:1px dashed #cbd5e1; border-radius:12px;">
                  <p style="margin-bottom:12px;">You have not booked any cars yet.</p>
                  <a href="car-listing.php" class="btn ryde-btn-sm">Browse Indian Cars</a>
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
