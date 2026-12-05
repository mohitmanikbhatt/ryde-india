<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$bookingId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$useremail = $_SESSION['login'];

$sql = "SELECT bk.*, v.VehiclesTitle, v.PricePerDay, v.RegistrationNo, v.City AS CarCity, v.SecurityDeposit AS CarDeposit, v.FuelType, v.Transmission,
               b.BrandName, u.FullName, u.EmailId, u.ContactNo, u.Address, u.City AS UserCity, u.State, u.DrivingLicenseNo
        FROM tblbooking bk
        JOIN tblvehicles v ON v.id = bk.VehicleId
        JOIN tblbrands b ON b.id = v.VehiclesBrand
        JOIN tblusers u ON u.EmailId = bk.userEmail
        WHERE bk.id = :id AND bk.userEmail = :email
        LIMIT 1";
$stmt = $dbh->prepare($sql);
$stmt->execute(array(':id' => $bookingId, ':email' => $useremail));
$inv = $stmt->fetch(PDO::FETCH_OBJ);

if (!$inv) {
    header('location:my-booking.php');
    exit;
}

$fromDt = parseDateSafe($inv->FromDate);
$toDt = parseDateSafe($inv->ToDate);
$days = !empty($inv->TotalDays) ? (int)$inv->TotalDays : (($fromDt && $toDt) ? max(1, (int)$fromDt->diff($toDt)->days) : 1);
$rentalType = !empty($inv->RentalType) ? $inv->RentalType : 'Self-Drive';
$depositBase = isset($inv->CarDeposit) ? (int)$inv->CarDeposit : 3000;
$fare = calculateBookingFare($inv->PricePerDay, $days, $rentalType, $depositBase);

$totalAmount = !empty($inv->TotalAmount) ? (int)$inv->TotalAmount : $fare['total_amount'];
$gstAmount = !empty($inv->GSTAmount) ? (int)$inv->GSTAmount : $fare['gst_amount'];
$cgst = (int)floor($gstAmount / 2);
$sgst = $gstAmount - $cgst;
$securityDeposit = isset($inv->SecurityDeposit) && $inv->TotalAmount > 0 ? (int)$inv->SecurityDeposit : $fare['security_deposit'];
$ref = !empty($inv->BookingNumber) ? $inv->BookingNumber : ('RYDE-' . str_pad((string)$inv->id, 4, '0', STR_PAD_LEFT));
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php $pageTitle = 'Tax Invoice ' . $ref . ' | Ryde India'; include('includes/head.php'); ?>
<style>
  body { background: #f1f5f9; }
  .invoice-sheet {
    max-width: 820px;
    margin: 36px auto;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
  }
  .inv-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 2px solid #0f172a;
    padding-bottom: 20px;
    margin-bottom: 24px;
  }
  .inv-table { width: 100%; border-collapse: collapse; margin: 22px 0; }
  .inv-table th { background: #0f172a; color: #fff; padding: 11px 14px; text-align: left; font-size: 13px; }
  .inv-table td { padding: 12px 14px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
  @media print {
    body { background: #fff; }
    .no-print { display: none !important; }
    .invoice-sheet { box-shadow: none; border: none; margin: 0; padding: 10px; }
  }
</style>
</head>
<body>
<div class="container no-print" style="max-width:820px; margin-top:24px; display:flex; justify-content:space-between; align-items:center;">
  <a href="my-booking.php" class="btn outline ryde-btn-sm"><i class="fa fa-arrow-left"></i> Back to My Bookings</a>
  <button type="button" onclick="window.print()" class="btn ryde-btn-sm"><i class="fa fa-print"></i> Print / Save PDF</button>
</div>

<div class="invoice-sheet">
  <div class="inv-header">
    <div>
      <div class="ryde-brand-name" style="font-size:26px;">RYDE<span>INDIA</span></div>
      <div style="font-size:12.5px; color:#475569; margin-top:4px;">
        Ryde India Mobility Pvt. Ltd.<br>
        Haldwani, Uttarakhand, India &bull; +91 9458162649<br>
        Email: mohitmbhatt22@gmail.com &bull; SAC: 996601
      </div>
    </div>
    <div style="text-align:right;">
      <h3 style="margin:0 0 6px; font-size:22px;">TAX INVOICE</h3>
      <div style="font-size:13px; color:#475569;">
        <strong>Invoice / Booking #:</strong> <?php echo e($ref); ?><br>
        <strong>Booked On:</strong> <?php echo e(date('d M Y', strtotime($inv->PostingDate))); ?><br>
        <strong>Status:</strong> <?php echo (int)$inv->Status === 1 ? 'Confirmed' : ((int)$inv->Status === 2 ? 'Cancelled' : 'Pending Approval'); ?>
      </div>
    </div>
  </div>

  <div class="row" style="margin-bottom:20px;">
    <div class="col-sm-6">
      <div style="font-size:11px; font-weight:800; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Billed To</div>
      <strong style="font-size:15px;"><?php echo e($inv->FullName); ?></strong><br>
      <span style="font-size:13px; color:#475569;">
        <?php echo e($inv->EmailId); ?> &bull; +91 <?php echo e($inv->ContactNo); ?><br>
        <?php echo e($inv->Address ?: 'India'); ?><br>
        <?php if (!empty($inv->DrivingLicenseNo)) { ?>DL No: <?php echo e($inv->DrivingLicenseNo); ?><?php } ?>
      </span>
    </div>
    <div class="col-sm-6 text-right">
      <div style="font-size:11px; font-weight:800; color:#64748b; text-transform:uppercase; margin-bottom:4px;">Trip &amp; Vehicle Summary</div>
      <strong style="font-size:15px;"><?php echo e($inv->BrandName . ' ' . $inv->VehiclesTitle); ?></strong><br>
      <span style="font-size:13px; color:#475569;">
        Reg: <?php echo e($inv->RegistrationNo ?: 'KA-01-RY'); ?> &bull; <?php echo e($inv->FuelType); ?> / <?php echo e($inv->Transmission); ?><br>
        Hub: <?php echo e($inv->PickupLocation ?: $inv->CarCity); ?> &bull; Mode: <?php echo e($rentalType); ?><br>
        Period: <?php echo e($inv->FromDate); ?> to <?php echo e($inv->ToDate); ?> (<?php echo $days; ?> day<?php echo $days > 1 ? 's' : ''; ?>)
      </span>
    </div>
  </div>

  <table class="inv-table">
    <thead>
      <tr>
        <th>Description</th>
        <th style="text-align:center;">Qty / Days</th>
        <th style="text-align:right;">Rate (₹)</th>
        <th style="text-align:right;">Amount (₹)</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Vehicle Rental Tariff &mdash; <?php echo e($inv->BrandName . ' ' . $inv->VehiclesTitle); ?></td>
        <td style="text-align:center;"><?php echo $days; ?></td>
        <td style="text-align:right;"><?php echo formatINR($inv->PricePerDay); ?></td>
        <td style="text-align:right;"><?php echo formatINR($fare['base_amount']); ?></td>
      </tr>
      <?php if ($fare['discount_amount'] > 0) { ?>
      <tr>
        <td style="color:#059669;">Long Trip Discount (<?php echo $fare['discount_rate']; ?>% off)</td>
        <td style="text-align:center;">-</td>
        <td style="text-align:right;">-</td>
        <td style="text-align:right; color:#059669;">-<?php echo formatINR($fare['discount_amount']); ?></td>
      </tr>
      <?php } ?>
      <?php if ($fare['chauffeur_fee'] > 0) { ?>
      <tr>
        <td>Chauffeur Allowance</td>
        <td style="text-align:center;"><?php echo $days; ?></td>
        <td style="text-align:right;"><?php echo formatINR(800); ?></td>
        <td style="text-align:right;"><?php echo formatINR($fare['chauffeur_fee']); ?></td>
      </tr>
      <?php } ?>
      <tr>
        <td>CGST (2.5%)</td>
        <td style="text-align:center;">-</td>
        <td style="text-align:right;">2.5%</td>
        <td style="text-align:right;"><?php echo formatINR($cgst); ?></td>
      </tr>
      <tr>
        <td>SGST (2.5%)</td>
        <td style="text-align:center;">-</td>
        <td style="text-align:right;">2.5%</td>
        <td style="text-align:right;"><?php echo formatINR($sgst); ?></td>
      </tr>
      <tr style="background:#f8fafc;">
        <td colspan="3" style="text-align:right; font-weight:800; font-size:16px;">Total Rental Payable (INR)</td>
        <td style="text-align:right; font-weight:800; font-size:18px; color:#e11d48;"><?php echo formatINR($totalAmount); ?></td>
      </tr>
    </tbody>
  </table>

  <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px 16px; font-size:12.5px; color:#475569;">
    <strong>Refundable Security Deposit:</strong> <?php echo formatINR($securityDeposit); ?> (collected via UPI/Card at vehicle handover &amp; refunded within 24 hours of return inspection).<br>
    <strong>Payment Status:</strong> <?php echo e($inv->PaymentStatus ?: 'Pay at Pickup'); ?>
    <?php if (!empty($inv->PaymentMethod)) { ?> (<?php echo e($inv->PaymentMethod); ?>)<?php } ?>
    <?php if (!empty($inv->PaymentRef)) { ?> &bull; <strong>Txn / UTR Ref:</strong> <?php echo e($inv->PaymentRef); ?><?php } ?>
    &bull; FASTag highway tolls settled at actuals.
  </div>
</div>
</body>
</html>
