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
    $vehicletitle = trim($_POST['vehicletitle'] ?? '');
    $brand = intval($_POST['brandname'] ?? 0);
    $vehicleoverview = trim($_POST['vehicalorcview'] ?? '');
    $priceperday = intval($_POST['priceperday'] ?? 0);
    $fueltype = trim($_POST['fueltype'] ?? 'Petrol');
    $modelyear = intval($_POST['modelyear'] ?? date('Y'));
    $seatingcapacity = intval($_POST['seatingcapacity'] ?? 5);
    $bodytype = trim($_POST['bodytype'] ?? 'SUV');
    $transmission = trim($_POST['transmission'] ?? 'Manual');
    $mileage = trim($_POST['mileage'] ?? '18.0 km/l');
    $city = trim($_POST['city'] ?? 'Bengaluru');
    $securitydeposit = intval($_POST['securitydeposit'] ?? 3000);
    $freekms = intval($_POST['freekms'] ?? 250);
    $extrakmrate = intval($_POST['extrakmrate'] ?? 12);
    $regno = trim($_POST['registrationno'] ?? '');
    $isfeatured = isset($_POST['isfeatured']) ? 1 : 0;

    $allowedExts = array('jpg', 'jpeg', 'png', 'webp');
    $uploadedNames = array();
    foreach (array('img1', 'img2', 'img3', 'img4', 'img5') as $field) {
        $fname = '';
        if (!empty($_FILES[$field]['name']) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExts, true)) {
                $safeName = time() . '_' . $field . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES[$field]['name']));
                if (move_uploaded_file($_FILES[$field]['tmp_name'], 'img/vehicleimages/' . $safeName)) {
                    $fname = $safeName;
                }
            }
        }
        $uploadedNames[$field] = $fname;
    }

    $sql = "INSERT INTO tblvehicles(
                VehiclesTitle, VehiclesBrand, VehiclesOverview, PricePerDay, FuelType, ModelYear, SeatingCapacity,
                BodyType, Transmission, Mileage, City, SecurityDeposit, FreeKmsPerDay, ExtraKmRate, RegistrationNo, IsFeatured,
                Vimage1, Vimage2, Vimage3, Vimage4, Vimage5,
                AirConditioner, PowerDoorLocks, AntiLockBrakingSystem, BrakeAssist, PowerSteering,
                DriverAirbag, PassengerAirbag, PowerWindows, CDPlayer, CentralLocking, CrashSensor, LeatherSeats
            ) VALUES (
                :vehicletitle, :brand, :vehicleoverview, :priceperday, :fueltype, :modelyear, :seatingcapacity,
                :bodytype, :transmission, :mileage, :city, :securitydeposit, :freekms, :extrakmrate, :regno, :isfeatured,
                :vimage1, :vimage2, :vimage3, :vimage4, :vimage5,
                :airconditioner, :powerdoorlocks, :antilockbrakingsys, :brakeassist, :powersteering,
                :driverairbag, :passengerairbag, :powerwindow, :cdplayer, :centrallocking, :crashcensor, :leatherseats
            )";
    $query = $dbh->prepare($sql);
    $query->execute(array(
        ':vehicletitle' => $vehicletitle,
        ':brand' => $brand,
        ':vehicleoverview' => $vehicleoverview,
        ':priceperday' => $priceperday,
        ':fueltype' => $fueltype,
        ':modelyear' => $modelyear,
        ':seatingcapacity' => $seatingcapacity,
        ':bodytype' => $bodytype,
        ':transmission' => $transmission,
        ':mileage' => $mileage,
        ':city' => $city,
        ':securitydeposit' => $securitydeposit,
        ':freekms' => $freekms,
        ':extrakmrate' => $extrakmrate,
        ':regno' => $regno,
        ':isfeatured' => $isfeatured,
        ':vimage1' => $uploadedNames['img1'],
        ':vimage2' => $uploadedNames['img2'],
        ':vimage3' => $uploadedNames['img3'],
        ':vimage4' => $uploadedNames['img4'],
        ':vimage5' => $uploadedNames['img5'],
        ':airconditioner' => isset($_POST['airconditioner']) ? 1 : 0,
        ':powerdoorlocks' => isset($_POST['powerdoorlocks']) ? 1 : 0,
        ':antilockbrakingsys' => isset($_POST['antilockbrakingsys']) ? 1 : 0,
        ':brakeassist' => isset($_POST['brakeassist']) ? 1 : 0,
        ':powersteering' => isset($_POST['powersteering']) ? 1 : 0,
        ':driverairbag' => isset($_POST['driverairbag']) ? 1 : 0,
        ':passengerairbag' => isset($_POST['passengerairbag']) ? 1 : 0,
        ':powerwindow' => isset($_POST['powerwindow']) ? 1 : 0,
        ':cdplayer' => isset($_POST['cdplayer']) ? 1 : 0,
        ':centrallocking' => isset($_POST['centrallocking']) ? 1 : 0,
        ':crashcensor' => isset($_POST['crashcensor']) ? 1 : 0,
        ':leatherseats' => isset($_POST['leatherseats']) ? 1 : 0,
    ));

    if ($dbh->lastInsertId()) {
        $msg = "Indian fleet vehicle added successfully.";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
$brands = $dbh->query("SELECT id, BrandName FROM tblbrands ORDER BY BrandName ASC")->fetchAll(PDO::FETCH_OBJ);
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
  <title>Ryde India | Add New Vehicle</title>
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/bootstrap-select.css">
  <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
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
          <h2 class="page-title">Add Indian Fleet Vehicle</h2>
          <?php if ($error) { ?><div class="errorWrap"><strong>ERROR:</strong> <?php echo e($error); ?></div><?php } elseif ($msg) { ?><div class="succWrap"><strong>SUCCESS:</strong> <?php echo e($msg); ?></div><?php } ?>

          <form method="post" class="form-horizontal" enctype="multipart/form-data">
            <div class="panel panel-default">
              <div class="panel-heading">Vehicle &amp; Indian Tariff Details</div>
              <div class="panel-body">
                <div class="form-group">
                  <label class="col-sm-2 control-label">Vehicle Title *</label>
                  <div class="col-sm-4"><input type="text" name="vehicletitle" placeholder="e.g. Swift ZXi+ AMT" class="form-control" required></div>
                  <label class="col-sm-2 control-label">Brand *</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="brandname" required>
                      <option value="">Select Brand</option>
                      <?php foreach ($brands as $b) { ?>
                        <option value="<?php echo (int)$b->id; ?>"><?php echo e($b->BrandName); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Overview *</label>
                  <div class="col-sm-10"><textarea class="form-control" name="vehicalorcview" rows="3" required></textarea></div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Price / Day (₹ INR) *</label>
                  <div class="col-sm-4"><input type="number" name="priceperday" placeholder="e.g. 1499" class="form-control" required></div>
                  <label class="col-sm-2 control-label">Fuel Type *</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="fueltype" required>
                      <option value="Petrol">Petrol</option>
                      <option value="Diesel">Diesel</option>
                      <option value="CNG">CNG</option>
                      <option value="Electric">Electric</option>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Segment *</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="bodytype" required>
                      <?php foreach (vehicleBodyTypes() as $bt) { ?>
                        <option value="<?php echo e($bt); ?>"><?php echo e($bt); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <label class="col-sm-2 control-label">Transmission *</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="transmission" required>
                      <?php foreach (vehicleTransmissions() as $tr) { ?>
                        <option value="<?php echo e($tr); ?>"><?php echo e($tr); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Hub City *</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="city" required>
                      <?php foreach (indianCities() as $c) { ?>
                        <option value="<?php echo e($c); ?>"><?php echo e($c); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <label class="col-sm-2 control-label">Mileage / Range</label>
                  <div class="col-sm-4"><input type="text" name="mileage" value="18.5 km/l" class="form-control"></div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Model Year *</label>
                  <div class="col-sm-4"><input type="number" name="modelyear" value="2024" class="form-control" required></div>
                  <label class="col-sm-2 control-label">Seating Capacity *</label>
                  <div class="col-sm-4"><input type="number" name="seatingcapacity" value="5" class="form-control" required></div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Security Deposit (₹)</label>
                  <div class="col-sm-4"><input type="number" name="securitydeposit" value="3000" class="form-control"></div>
                  <label class="col-sm-2 control-label">Free Kms / Day</label>
                  <div class="col-sm-4"><input type="number" name="freekms" value="250" class="form-control"></div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Extra Km Rate (₹/km)</label>
                  <div class="col-sm-4"><input type="number" name="extrakmrate" value="12" class="form-control"></div>
                  <label class="col-sm-2 control-label">Registration Series</label>
                  <div class="col-sm-4"><input type="text" name="registrationno" placeholder="e.g. KA-01-RY-2041" class="form-control"></div>
                </div>

                <div class="form-group">
                  <div class="col-sm-offset-2 col-sm-10">
                    <label class="checkbox-inline"><input type="checkbox" name="isfeatured" value="1" checked> Feature on Homepage</label>
                  </div>
                </div>

                <div class="hr-dashed"></div>
                <h4><b>Upload Images</b></h4>
                <div class="form-group">
                  <div class="col-sm-4">Primary Image *<input type="file" name="img1" accept="image/*" required></div>
                  <div class="col-sm-4">Image 2<input type="file" name="img2" accept="image/*"></div>
                  <div class="col-sm-4">Image 3<input type="file" name="img3" accept="image/*"></div>
                </div>
                <div class="form-group">
                  <div class="col-sm-4">Image 4<input type="file" name="img4" accept="image/*"></div>
                  <div class="col-sm-4">Image 5<input type="file" name="img5" accept="image/*"></div>
                </div>
              </div>
            </div>

            <div class="panel panel-default">
              <div class="panel-heading">Accessories &amp; Safety</div>
              <div class="panel-body">
                <?php
                $accFields = array(
                    'airconditioner' => 'Air Conditioner',
                    'powerdoorlocks' => 'Power Door Locks',
                    'antilockbrakingsys' => 'AntiLock Braking System (ABS)',
                    'brakeassist' => 'Brake Assist',
                    'powersteering' => 'Power Steering',
                    'driverairbag' => 'Driver Airbag',
                    'passengerairbag' => 'Passenger Airbag',
                    'powerwindow' => 'Power Windows',
                    'cdplayer' => 'Infotainment / Audio',
                    'centrallocking' => 'Central Locking',
                    'crashcensor' => 'Crash Sensor',
                    'leatherseats' => 'Leather / Premium Seats',
                );
                ?>
                <div class="row">
                  <?php foreach ($accFields as $name => $label) { ?>
                  <div class="col-sm-3" style="margin-bottom:10px;">
                    <label class="checkbox-inline">
                      <input type="checkbox" name="<?php echo e($name); ?>" value="1" checked> <?php echo e($label); ?>
                    </label>
                  </div>
                  <?php } ?>
                </div>
                <div class="hr-dashed"></div>
                <button class="btn btn-primary" name="submit" type="submit">Add Vehicle to Fleet</button>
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
