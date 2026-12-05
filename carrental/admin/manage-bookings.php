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
if (isset($_REQUEST['eid'])) {
    $eid = intval($_GET['eid']);
    $sql = "UPDATE tblbooking SET Status = 2 WHERE id = :eid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':eid', $eid, PDO::PARAM_INT);
    $query->execute();
    $msg = "Booking cancelled successfully.";
}

if (isset($_REQUEST['aeid'])) {
    $aeid = intval($_GET['aeid']);
    $sql = "UPDATE tblbooking SET Status = 1 WHERE id = :aeid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':aeid', $aeid, PDO::PARAM_INT);
    $query->execute();
    $msg = "Booking confirmed successfully.";
}

if (isset($_REQUEST['pid'])) {
    $pid = intval($_GET['pid']);
    $sql = "UPDATE tblbooking SET PaymentStatus = 'Paid Online', Status = 1 WHERE id = :pid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':pid', $pid, PDO::PARAM_INT);
    $query->execute();
    $msg = "Payment verified & booking confirmed.";
}
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
  <title>Ryde India | Manage Bookings</title>
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .errorWrap { padding: 10px; margin: 0 0 20px 0; background: #fff; border-left: 4px solid #dd3d36; box-shadow: 0 1px 1px 0 rgba(0,0,0,.1); }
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
            <h2 class="page-title">Manage Bookings</h2>
            <div class="panel panel-default">
              <div class="panel-heading">Reservations &amp; Revenue</div>
              <div class="panel-body">
                <?php if ($error) { ?><div class="errorWrap"><strong>ERROR:</strong> <?php echo e($error); ?></div><?php } elseif ($msg) { ?><div class="succWrap"><strong>SUCCESS:</strong> <?php echo e($msg); ?></div><?php } ?>
                <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Booking Ref</th>
                      <th>Customer</th>
                      <th>Vehicle</th>
                      <th>Hub &amp; Mode</th>
                      <th>Dates</th>
                      <th>Fare (₹)</th>
                      <th>Payment / UTR</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sql = "SELECT u.FullName, u.ContactNo, b.BrandName, v.VehiclesTitle, v.PricePerDay,
                                   bk.id, bk.BookingNumber, bk.FromDate, bk.ToDate, bk.PickupLocation, bk.RentalType,
                                   bk.TotalDays, bk.TotalAmount, bk.PaymentStatus, bk.PaymentMethod, bk.PaymentRef,
                                   bk.message, bk.VehicleId AS vid, bk.Status, bk.PostingDate
                            FROM tblbooking bk
                            JOIN tblvehicles v ON v.id = bk.VehicleId
                            JOIN tblusers u ON u.EmailId = bk.userEmail
                            JOIN tblbrands b ON v.VehiclesBrand = b.id
                            ORDER BY bk.id DESC";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    $cnt = 1;
                    foreach ($results as $result) {
                        $ref = $result->BookingNumber ?: ('RYDE-' . $result->id);
                        $amt = !empty($result->TotalAmount) ? $result->TotalAmount : $result->PricePerDay;
                        $pStatus = $result->PaymentStatus ?: 'Pay at Pickup';
                    ?>
                    <tr>
                      <td><?php echo $cnt; ?></td>
                      <td><strong><?php echo e($ref); ?></strong></td>
                      <td><?php echo e($result->FullName); ?><br><small class="text-muted"><?php echo e($result->ContactNo); ?></small></td>
                      <td><a href="edit-vehicle.php?id=<?php echo (int)$result->vid; ?>"><?php echo e($result->BrandName . ' ' . $result->VehiclesTitle); ?></a></td>
                      <td><?php echo e($result->PickupLocation ?: 'Bengaluru'); ?><br><small class="text-muted"><?php echo e($result->RentalType ?: 'Self-Drive'); ?></small></td>
                      <td><?php echo e($result->FromDate . ' to ' . $result->ToDate); ?><br><small class="text-muted"><?php echo (int)($result->TotalDays ?: 1); ?> day(s)</small></td>
                      <td><strong><?php echo formatINR($amt); ?></strong></td>
                      <td>
                        <span class="label <?php echo $pStatus === 'Paid Online' ? 'label-success' : ($pStatus === 'UPI Verification Pending' ? 'label-info' : 'label-default'); ?>">
                          <?php echo e($pStatus); ?>
                        </span>
                        <?php if (!empty($result->PaymentRef)) { ?><br><small>UTR: <code><?php echo e($result->PaymentRef); ?></code></small><?php } ?>
                      </td>
                      <td>
                        <?php if ((int)$result->Status === 1) { ?>
                          <span class="label label-success">Confirmed</span>
                        <?php } elseif ((int)$result->Status === 2) { ?>
                          <span class="label label-danger">Cancelled</span>
                        <?php } else { ?>
                          <span class="label label-warning">Pending</span>
                        <?php } ?>
                      </td>
                      <td>
                        <?php if ($pStatus !== 'Paid Online') { ?>
                          <a href="manage-bookings.php?pid=<?php echo (int)$result->id; ?>" onclick="return confirm('Mark payment verified & confirm booking?');" class="btn btn-xs btn-primary" style="margin-bottom:3px;">Verify Paid</a>
                        <?php } ?>
                        <a href="manage-bookings.php?aeid=<?php echo (int)$result->id; ?>" onclick="return confirm('Confirm this booking?');" class="btn btn-xs btn-success">Confirm</a>
                        <a href="manage-bookings.php?eid=<?php echo (int)$result->id; ?>" onclick="return confirm('Cancel this booking?');" class="btn btn-xs btn-danger">Cancel</a>
                      </td>
                    </tr>
                    <?php $cnt++; } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="js/jquery.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.dataTables.min.js"></script>
  <script src="js/dataTables.bootstrap.min.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
