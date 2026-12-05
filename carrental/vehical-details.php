<?php
session_start();
include('includes/config.php');
error_reporting(0);

$vhid = isset($_GET['vhid']) ? intval($_GET['vhid']) : 0;
$bookingError = '';
$bookingSuccess = '';
$createdBookingRef = '';
$createdBookingId = 0;

// Fetch selected vehicle upfront so booking calculation uses authoritative DB price
$vStmt = $dbh->prepare("SELECT v.*, b.BrandName, b.id AS bid FROM tblvehicles v JOIN tblbrands b ON b.id = v.VehiclesBrand WHERE v.id = :vhid LIMIT 1");
$vStmt->bindParam(':vhid', $vhid, PDO::PARAM_INT);
$vStmt->execute();
$vehicle = $vStmt->fetch(PDO::FETCH_OBJ);

if ($vehicle && isset($_POST['submit'])) {
    if (empty($_SESSION['login'])) {
        $bookingError = 'Please sign in to your Ryde India account before booking.';
    } else {
        $fromRaw = trim($_POST['fromdate'] ?? '');
        $toRaw = trim($_POST['todate'] ?? '');
        $pickupLoc = trim($_POST['pickuplocation'] ?? ($vehicle->City ?: 'Bengaluru'));
        $rentalType = ($_POST['rentaltype'] ?? 'Self-Drive') === 'Chauffeur-Driven' ? 'Chauffeur-Driven' : 'Self-Drive';
        $message = trim($_POST['message'] ?? '');
        $useremail = $_SESSION['login'];

        $fromDt = parseDateSafe($fromRaw);
        $toDt = parseDateSafe($toRaw);
        $today = new DateTimeImmutable('today');

        if (!$fromDt || !$toDt) {
            $bookingError = 'Please enter valid Pickup and Return dates.';
        } elseif ($fromDt < $today) {
            $bookingError = 'Pickup date cannot be in the past.';
        } elseif ($toDt < $fromDt) {
            $bookingError = 'Return date must be on or after the Pickup date.';
        } else {
            // Check overlapping pending/confirmed bookings for this vehicle
            $fromIso = $fromDt->format('Y-m-d');
            $toIso = $toDt->format('Y-m-d');
            $overlapStmt = $dbh->prepare("SELECT FromDate, ToDate FROM tblbooking WHERE VehicleId = :vhid AND Status IN (0, 1)");
            $overlapStmt->execute(array(':vhid' => $vhid));
            $existingBookings = $overlapStmt->fetchAll(PDO::FETCH_OBJ);

            $hasConflict = false;
            foreach ($existingBookings as $eb) {
                $ebFrom = parseDateSafe($eb->FromDate);
                $ebTo = parseDateSafe($eb->ToDate);
                if ($ebFrom && $ebTo && ($fromDt <= $ebTo && $toDt >= $ebFrom)) {
                    $hasConflict = true;
                    break;
                }
            }

            if ($hasConflict) {
                $bookingError = 'This vehicle is already reserved for overlapping dates. Please choose different dates or another car.';
            } else {
                $diffDays = (int)$fromDt->diff($toDt)->days;
                $days = max(1, $diffDays); // Same-day return counts as 1 rental day
                $depositBase = isset($vehicle->SecurityDeposit) ? (int)$vehicle->SecurityDeposit : 3000;
                $fare = calculateBookingFare($vehicle->PricePerDay, $days, $rentalType, $depositBase);

                $bookingNo = 'RYDE-' . date('Y') . '-' . random_int(1000, 9999);
                $status = 0;
                $payChoice = ($_POST['paymentchoice'] ?? 'upi') === 'pickup' ? 'pickup' : 'online';
                $paymentStatus = ($payChoice === 'online') ? 'Pending Payment' : 'Pay at Pickup';
                $paymentMethod = ($payChoice === 'online') ? 'UPI' : 'Pay at Pickup';

                $ins = $dbh->prepare("INSERT INTO tblbooking(BookingNumber, userEmail, VehicleId, FromDate, ToDate, PickupLocation, RentalType, TotalDays, TotalAmount, GSTAmount, SecurityDeposit, PaymentStatus, PaymentMethod, message, Status)
                    VALUES(:bno, :useremail, :vhid, :fromdate, :todate, :pickup, :rtype, :days, :total, :gst, :deposit, :pstatus, :pmethod, :message, :status)");
                $ins->execute(array(
                    ':bno' => $bookingNo,
                    ':useremail' => $useremail,
                    ':vhid' => $vhid,
                    ':fromdate' => $fromIso,
                    ':todate' => $toIso,
                    ':pickup' => $pickupLoc,
                    ':rtype' => $rentalType,
                    ':days' => $fare['days'],
                    ':total' => $fare['total_amount'],
                    ':gst' => $fare['gst_amount'],
                    ':deposit' => $fare['security_deposit'],
                    ':pstatus' => $paymentStatus,
                    ':pmethod' => $paymentMethod,
                    ':message' => $message,
                    ':status' => $status,
                ));

                $newId = (int)$dbh->lastInsertId();
                if ($newId > 0) {
                    if ($payChoice === 'online') {
                        header("Location: payment.php?booking_id=" . $newId);
                        exit;
                    }
                    $createdBookingId = $newId;
                    $createdBookingRef = $bookingNo;
                    $bookingSuccess = "Booking {$bookingNo} submitted! Total fare: " . formatINR($fare['total_amount']) . " ({$fare['days']} day" . ($fare['days'] > 1 ? 's' : '') . ", incl. 5% GST).";
                } else {
                    $bookingError = 'Could not save your booking. Please try again.';
                }
            }
        }
    }
}

$pageTitle = $vehicle ? ($vehicle->BrandName . ' ' . $vehicle->VehiclesTitle . ' | Ryde India') : 'Vehicle Not Found | Ryde India';
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php include('includes/head.php'); ?>
</head>
<body>
<?php include('includes/colorswitcher.php'); ?>
<?php include('includes/header.php'); ?>

<?php if (!$vehicle) { ?>
<section class="ryde-section-pad">
  <div class="container">
    <div class="ryde-legal-doc text-center">
      <h3>Vehicle Not Found</h3>
      <p>The requested vehicle could not be found in our active Indian fleet.</p>
      <a href="car-listing.php" class="btn">Browse All Indian Cars</a>
    </div>
  </div>
</section>
<?php } else {
    $_SESSION['brndid'] = $vehicle->bid;
    $bodyType = !empty($vehicle->BodyType) ? $vehicle->BodyType : 'SUV';
    $transmission = !empty($vehicle->Transmission) ? $vehicle->Transmission : 'Manual';
    $mileage = !empty($vehicle->Mileage) ? $vehicle->Mileage : '18.0 km/l';
    $city = !empty($vehicle->City) ? $vehicle->City : 'Bengaluru';
    $deposit = isset($vehicle->SecurityDeposit) ? (int)$vehicle->SecurityDeposit : 3000;
    $freeKms = !empty($vehicle->FreeKmsPerDay) ? (int)$vehicle->FreeKmsPerDay : 250;
    $extraKm = !empty($vehicle->ExtraKmRate) ? (int)$vehicle->ExtraKmRate : 12;
    $regNo = !empty($vehicle->RegistrationNo) ? $vehicle->RegistrationNo : 'IND-RYDE';

    $gallery = array();
    foreach (array('Vimage1', 'Vimage2', 'Vimage3', 'Vimage4', 'Vimage5') as $col) {
        if (!empty($vehicle->$col)) {
            $gallery[] = $vehicle->$col;
        }
    }
    if (empty($gallery)) {
        $gallery[] = 'car_755x430.png';
    }

    $accessories = array(
        'Air Conditioner' => $vehicle->AirConditioner,
        'ABS (Anti-Lock Braking)' => $vehicle->AntiLockBrakingSystem,
        'Brake Assist' => $vehicle->BrakeAssist,
        'Power Steering' => $vehicle->PowerSteering,
        'Power Windows' => $vehicle->PowerWindows,
        'Infotainment / Audio' => $vehicle->CDPlayer,
        'Leather / Premium Seats' => $vehicle->LeatherSeats,
        'Central Locking' => $vehicle->CentralLocking,
        'Power Door Locks' => $vehicle->PowerDoorLocks,
        'Driver Airbag' => $vehicle->DriverAirbag,
        'Passenger Airbag' => $vehicle->PassengerAirbag,
        'Crash / Impact Sensor' => $vehicle->CrashSensor,
    );

    $defaultFrom = date('Y-m-d', strtotime('+1 day'));
    $defaultTo = date('Y-m-d', strtotime('+3 days'));

    // Fetch upcoming reserved date ranges to show transparent availability
    $resStmt = $dbh->prepare("SELECT FromDate, ToDate, Status FROM tblbooking WHERE VehicleId = :vhid AND Status IN (0, 1) ORDER BY id DESC LIMIT 5");
    $resStmt->execute(array(':vhid' => $vhid));
    $reservedRanges = $resStmt->fetchAll(PDO::FETCH_OBJ);
?>

<!-- Vehicle Gallery -->
<section id="listing_img_slider">
  <?php foreach ($gallery as $img) { ?>
    <div><img src="<?php echo e(getVehicleImagePath($img)); ?>" class="img-responsive" alt="<?php echo e($vehicle->BrandName . ' ' . $vehicle->VehiclesTitle); ?>" style="width:100%; height:360px; object-fit:cover;"></div>
  <?php } ?>
</section>

<!-- Listing Detail -->
<section class="listing-detail">
  <div class="container">
    <?php if ($bookingError !== '') { ?>
      <div class="ryde-alert error"><i class="fa fa-exclamation-circle"></i> <?php echo e($bookingError); ?></div>
    <?php } elseif ($bookingSuccess !== '') { ?>
      <div class="ryde-alert success">
        <i class="fa fa-check-circle"></i> <?php echo e($bookingSuccess); ?>
        <div style="margin-top:10px; display:flex; gap:10px; flex-wrap:wrap;">
          <a href="my-booking.php" class="btn ryde-btn-sm">View My Bookings</a>
          <?php if ($createdBookingId > 0) { ?>
            <a href="booking-invoice.php?id=<?php echo $createdBookingId; ?>" class="btn outline ryde-btn-sm"><i class="fa fa-file-text-o"></i> View GST Invoice</a>
          <?php } ?>
        </div>
      </div>
    <?php } ?>

    <div class="listing_detail_head row" style="align-items:center;">
      <div class="col-md-8">
        <span class="ryde-section-eyebrow" style="margin-bottom:4px;"><?php echo e($vehicle->BrandName); ?> &bull; <?php echo e($bodyType); ?> &bull; <?php echo e($city); ?> Hub</span>
        <h2 style="margin-bottom:6px;"><?php echo e($vehicle->BrandName . ' ' . $vehicle->VehiclesTitle); ?></h2>
        <p style="font-size:13.5px; color:#64748b; margin:0;">
          <i class="fa fa-shield" style="color:#059669;"></i> FASTag Enabled &bull; Reg Series: <?php echo e($regNo); ?> &bull; <?php echo $freeKms; ?> km/day included (Extra: <?php echo formatINR($extraKm); ?>/km)
        </p>
      </div>
      <div class="col-md-4 text-right">
        <div class="price_info" style="text-align:right;">
          <p style="color:#e11d48; margin-bottom:2px;"><?php echo formatINR($vehicle->PricePerDay); ?></p>
          <span style="font-size:13px; color:#64748b; font-weight:700;">Per Day + 5% GST</span>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-8">
        <div class="main_features">
          <ul style="display:flex; flex-wrap:wrap; gap:12px; padding:0;">
            <li style="flex:1; min-width:110px; border-radius:10px;">
              <i class="fa fa-calendar" aria-hidden="true"></i>
              <h5><?php echo (int)$vehicle->ModelYear; ?></h5>
              <p>Model Year</p>
            </li>
            <li style="flex:1; min-width:110px; border-radius:10px;">
              <i class="fa fa-tint" aria-hidden="true"></i>
              <h5><?php echo e($vehicle->FuelType); ?></h5>
              <p>Fuel Type</p>
            </li>
            <li style="flex:1; min-width:110px; border-radius:10px;">
              <i class="fa fa-cogs" aria-hidden="true"></i>
              <h5><?php echo e($transmission); ?></h5>
              <p>Gearbox</p>
            </li>
            <li style="flex:1; min-width:110px; border-radius:10px;">
              <i class="fa fa-users" aria-hidden="true"></i>
              <h5><?php echo (int)$vehicle->SeatingCapacity; ?> Seats</h5>
              <p>Capacity</p>
            </li>
            <li style="flex:1; min-width:110px; border-radius:10px;">
              <i class="fa fa-tachometer" aria-hidden="true"></i>
              <h5><?php echo e($mileage); ?></h5>
              <p>Efficiency</p>
            </li>
          </ul>
        </div>

        <div class="listing_more_info">
          <div class="listing_detail_wrap" style="border-radius:14px; overflow:hidden; border:1px solid #e2e8f0;">
            <ul class="nav nav-tabs gray-bg" role="tablist">
              <li role="presentation" class="active"><a href="#vehicle-overview" aria-controls="vehicle-overview" role="tab" data-toggle="tab">Overview &amp; Tariff Rules</a></li>
              <li role="presentation"><a href="#accessories" aria-controls="accessories" role="tab" data-toggle="tab">Features &amp; Safety</a></li>
            </ul>
            <div class="tab-content" style="padding:24px;">
              <div role="tabpanel" class="tab-pane active" id="vehicle-overview">
                <p style="font-size:15px; line-height:1.75; color:#334155;"><?php echo nl2br(e($vehicle->VehiclesOverview)); ?></p>
                <div class="ryde-fare-box" style="margin-top:18px;">
                  <strong style="display:block; margin-bottom:8px; color:#0f172a;">Indian Rental Tariff &amp; Policy Highlights</strong>
                  <div class="ryde-fare-row"><span>Included Kilometres</span><strong><?php echo $freeKms; ?> km / day</strong></div>
                  <div class="ryde-fare-row"><span>Extra Kilometre Charge</span><strong><?php echo formatINR($extraKm); ?> / km</strong></div>
                  <div class="ryde-fare-row"><span>Refundable Security Deposit (Self-Drive)</span><strong><?php echo formatINR($deposit); ?> (via UPI/Card)</strong></div>
                  <div class="ryde-fare-row"><span>Weekly / Long-Trip Discount</span><strong>10% off (7+ days) &bull; 15% off (15+ days)</strong></div>
                  <div class="ryde-fare-row" style="margin-bottom:0;"><span>Required KYC</span><strong>Original Driving License + Aadhaar/Passport</strong></div>
                </div>
              </div>

              <div role="tabpanel" class="tab-pane" id="accessories">
                <div class="row">
                  <?php foreach ($accessories as $label => $enabled) { ?>
                    <div class="col-sm-6" style="margin-bottom:10px;">
                      <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; border:1px solid #e2e8f0; border-radius:8px; background:#f8fafc;">
                        <span style="font-size:13.5px; font-weight:600; color:#1e293b;"><?php echo e($label); ?></span>
                        <?php if ((int)$enabled === 1) { ?>
                          <span style="color:#059669; font-weight:800;"><i class="fa fa-check-circle"></i> Yes</span>
                        <?php } else { ?>
                          <span style="color:#94a3b8; font-weight:600;"><i class="fa fa-times-circle"></i> No</span>
                        <?php } ?>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Booking Sidebar with Live Fare Calculator -->
      <aside class="col-md-4">
        <div class="sidebar_widget" style="border-radius:14px; border:1px solid #e2e8f0; padding:22px; box-shadow:0 12px 30px -10px rgba(15,23,42,0.12);">
          <div class="widget_heading" style="margin-bottom:16px;">
            <h5><i class="fa fa-calendar-check-o" aria-hidden="true"></i> Book This Car</h5>
          </div>
          <?php if (!empty($reservedRanges)) { ?>
            <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:10px 12px; margin-bottom:14px; font-size:12px; color:#92400e;">
              <strong><i class="fa fa-info-circle"></i> Upcoming Reserved Dates:</strong>
              <ul style="margin:4px 0 0 16px; padding:0;">
                <?php foreach ($reservedRanges as $rr) { ?>
                  <li style="font-size:12px; margin:0; line-height:1.5;"><?php echo e($rr->FromDate); ?> to <?php echo e($rr->ToDate); ?> (<?php echo (int)$rr->Status === 1 ? 'Confirmed' : 'Pending'; ?>)</li>
                <?php } ?>
              </ul>
            </div>
          <?php } ?>
          <form method="post" id="rydeBookingForm">
            <div class="form-group">
              <label style="font-size:12px; font-weight:700; color:#475569;">Pickup Hub City</label>
              <select class="form-control" name="pickuplocation" required>
                <?php foreach (indianCities() as $c) { ?>
                  <option value="<?php echo e($c); ?>" <?php echo $city === $c ? 'selected' : ''; ?>><?php echo e($c); ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="row">
              <div class="col-xs-6">
                <div class="form-group">
                  <label style="font-size:12px; font-weight:700; color:#475569;">Pickup Date</label>
                  <input type="date" class="form-control" name="fromdate" id="bkFromDate" min="<?php echo date('Y-m-d'); ?>" value="<?php echo $defaultFrom; ?>" required>
                </div>
              </div>
              <div class="col-xs-6">
                <div class="form-group">
                  <label style="font-size:12px; font-weight:700; color:#475569;">Return Date</label>
                  <input type="date" class="form-control" name="todate" id="bkToDate" min="<?php echo date('Y-m-d'); ?>" value="<?php echo $defaultTo; ?>" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label style="font-size:12px; font-weight:700; color:#475569;">Rental Option</label>
              <select class="form-control" name="rentaltype" id="bkRentalType">
                <option value="Self-Drive">Self-Drive (Own Driving License)</option>
                <option value="Chauffeur-Driven">Chauffeur-Driven (+<?php echo formatINR(800); ?>/day, ₹0 Deposit)</option>
              </select>
            </div>

            <!-- Live Fare Breakdown -->
            <div class="ryde-fare-box">
              <div class="ryde-fare-row">
                <span>Tariff (<span id="calcDays">2</span> day<span id="calcDaysPlural">s</span> &times; <?php echo formatINR($vehicle->PricePerDay); ?>)</span>
                <strong id="calcBase">--</strong>
              </div>
              <div class="ryde-fare-row discount" id="calcDiscountRow" style="display:none;">
                <span>Long Trip Discount (<span id="calcDiscountPct">10</span>%)</span>
                <span id="calcDiscount">-₹0</span>
              </div>
              <div class="ryde-fare-row" id="calcChauffeurRow" style="display:none;">
                <span>Chauffeur Allowance (₹800/day)</span>
                <strong id="calcChauffeur">₹0</strong>
              </div>
              <div class="ryde-fare-row">
                <span>GST (5%)</span>
                <strong id="calcGst">--</strong>
              </div>
              <div class="ryde-fare-total">
                <span>Total Payable</span>
                <span id="calcTotal" style="color:#e11d48;">--</span>
              </div>
              <div class="ryde-deposit-note" id="calcDepositNote">
                + Refundable Security Deposit: <strong><?php echo formatINR($deposit); ?></strong> (collected at pickup)
              </div>
            </div>

            <div class="form-group">
              <label style="font-size:12px; font-weight:700; color:#475569;">Payment Option</label>
              <select class="form-control" name="paymentchoice">
                <option value="online">Pay Online Now (0% Fee UPI QR / Card)</option>
                <option value="pickup">Pay at Pickup (Cash / UPI at Handover)</option>
              </select>
            </div>

            <div class="form-group">
              <label style="font-size:12px; font-weight:700; color:#475569;">Pickup Notes / Flight or Address</label>
              <textarea rows="3" class="form-control" name="message" placeholder="e.g., Pickup at 9:30 AM from Kempegowda Airport / Indiranagar hub" required></textarea>
            </div>

            <?php if (!empty($_SESSION['login'])) { ?>
              <div class="form-group" style="margin-bottom:0;">
                <button type="submit" name="submit" class="btn btn-block">Confirm Booking Request</button>
              </div>
            <?php } else { ?>
              <a href="#loginform" class="btn btn-block uppercase" data-toggle="modal" data-dismiss="modal">Sign In to Book Now</a>
            <?php } ?>
          </form>
        </div>
      </aside>
    </div>

    <div class="space-20"></div>
    <div class="divider"></div>

    <!-- Similar Cars -->
    <div class="similar_cars">
      <h3>Similar <?php echo e($vehicle->BrandName); ?> Cars</h3>
      <div class="row ryde-flex-row">
        <?php
        $bid = (int)$vehicle->bid;
        $simStmt = $dbh->prepare("SELECT v.*, b.BrandName FROM tblvehicles v JOIN tblbrands b ON b.id = v.VehiclesBrand WHERE v.VehiclesBrand = :bid AND v.id != :vhid LIMIT 4");
        $simStmt->execute(array(':bid' => $bid, ':vhid' => $vhid));
        $simCars = $simStmt->fetchAll(PDO::FETCH_OBJ);
        if (count($simCars) === 0) {
            $simStmt = $dbh->prepare("SELECT v.*, b.BrandName FROM tblvehicles v JOIN tblbrands b ON b.id = v.VehiclesBrand WHERE v.id != :vhid ORDER BY v.PricePerDay ASC LIMIT 4");
            $simStmt->execute(array(':vhid' => $vhid));
            $simCars = $simStmt->fetchAll(PDO::FETCH_OBJ);
        }
        foreach ($simCars as $sc) {
        ?>
        <div class="col-md-3 col-sm-6">
          <div class="ryde-car-card">
            <div class="ryde-car-media" style="height:165px;">
              <a href="vehical-details.php?vhid=<?php echo (int)$sc->id; ?>">
                <img src="<?php echo e(getVehicleImagePath($sc->Vimage1)); ?>" alt="<?php echo e($sc->VehiclesTitle); ?>">
              </a>
            </div>
            <div class="ryde-car-body">
              <div class="ryde-car-brand"><?php echo e($sc->BrandName); ?></div>
              <h5 class="ryde-car-title" style="font-size:15px; margin-bottom:8px;">
                <a href="vehical-details.php?vhid=<?php echo (int)$sc->id; ?>"><?php echo e($sc->VehiclesTitle); ?></a>
              </h5>
              <div style="font-size:16px; font-weight:800; color:#e11d48; margin-bottom:8px;">
                <?php echo formatINR($sc->PricePerDay); ?> <span style="font-size:11px; color:#64748b; font-weight:600;">/ day</span>
              </div>
              <a href="vehical-details.php?vhid=<?php echo (int)$sc->id; ?>" class="btn ryde-btn-sm btn-block">View Car</a>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>
</section>
<?php } ?>

<?php include('includes/footer.php'); ?>
<div id="back-top" class="back-top"><a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i></a></div>
<?php include('includes/login.php'); ?>
<?php include('includes/registration.php'); ?>
<?php include('includes/forgotpassword.php'); ?>

<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/interface.js"></script>
<script src="assets/switcher/js/switcher.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script>
<script src="assets/js/slick.min.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<?php if ($vehicle) { ?>
<script>
(function() {
  var dailyRate = <?php echo (int)$vehicle->PricePerDay; ?>;
  var baseDeposit = <?php echo (int)$deposit; ?>;
  var fromInput = document.getElementById('bkFromDate');
  var toInput = document.getElementById('bkToDate');
  var typeInput = document.getElementById('bkRentalType');

  function formatINR(num) {
    return '₹' + Math.round(num).toLocaleString('en-IN');
  }

  function recalc() {
    var d1 = new Date(fromInput.value);
    var d2 = new Date(toInput.value);
    var days = 1;
    if (!isNaN(d1.getTime()) && !isNaN(d2.getTime()) && d2 >= d1) {
      days = Math.max(1, Math.round((d2 - d1) / (1000 * 60 * 60 * 24)));
    }
    var base = dailyRate * days;
    var discRate = days >= 15 ? 0.15 : (days >= 7 ? 0.10 : 0);
    var discAmt = Math.round(base * discRate);
    var isChauffeur = typeInput.value === 'Chauffeur-Driven';
    var chauffeurFee = isChauffeur ? (800 * days) : 0;
    var subtotal = (base - discAmt) + chauffeurFee;
    var gst = Math.round(subtotal * 0.05);
    var total = subtotal + gst;

    document.getElementById('calcDays').textContent = days;
    document.getElementById('calcDaysPlural').textContent = days > 1 ? 's' : '';
    document.getElementById('calcBase').textContent = formatINR(base);

    var discRow = document.getElementById('calcDiscountRow');
    if (discAmt > 0) {
      discRow.style.display = 'flex';
      document.getElementById('calcDiscountPct').textContent = Math.round(discRate * 100);
      document.getElementById('calcDiscount').textContent = '-' + formatINR(discAmt);
    } else {
      discRow.style.display = 'none';
    }

    var chRow = document.getElementById('calcChauffeurRow');
    if (chauffeurFee > 0) {
      chRow.style.display = 'flex';
      document.getElementById('calcChauffeur').textContent = formatINR(chauffeurFee);
    } else {
      chRow.style.display = 'none';
    }

    document.getElementById('calcGst').textContent = formatINR(gst);
    var totalEl = document.getElementById('calcTotal');
    totalEl.textContent = formatINR(total);
    totalEl.classList.remove('ryde-price-pop');
    void totalEl.offsetWidth;
    totalEl.classList.add('ryde-price-pop');

    var depNote = document.getElementById('calcDepositNote');
    if (isChauffeur) {
      depNote.innerHTML = '<strong>₹0 Security Deposit</strong> for Chauffeur-Driven rides.';
    } else {
      depNote.innerHTML = '+ Refundable Security Deposit: <strong>' + formatINR(baseDeposit) + '</strong> (collected via UPI/Card at pickup)';
    }
  }

  fromInput.addEventListener('change', function() {
    if (toInput.value < fromInput.value) {
      toInput.value = fromInput.value;
    }
    toInput.min = fromInput.value;
    recalc();
  });
  toInput.addEventListener('change', recalc);
  typeInput.addEventListener('change', recalc);
  recalc();
})();
</script>
<?php } ?>
</body>
</html>
