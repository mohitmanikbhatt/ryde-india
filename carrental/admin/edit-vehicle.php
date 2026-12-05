<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
}

$id = intval($_GET['id'] ?? 0);
$msg = '';

if (isset($_POST['submit'])) {
    $sql = "UPDATE tblvehicles SET
                VehiclesTitle = :vehicletitle,
                VehiclesBrand = :brand,
                VehiclesOverview = :vehicleoverview,
                PricePerDay = :priceperday,
                FuelType = :fueltype,
                ModelYear = :modelyear,
                SeatingCapacity = :seatingcapacity,
                BodyType = :bodytype,
                Transmission = :transmission,
                Mileage = :mileage,
                City = :city,
                SecurityDeposit = :securitydeposit,
                FreeKmsPerDay = :freekms,
                ExtraKmRate = :extrakmrate,
                RegistrationNo = :regno,
                IsFeatured = :isfeatured,
                AirConditioner = :airconditioner,
                PowerDoorLocks = :powerdoorlocks,
                AntiLockBrakingSystem = :antilockbrakingsys,
                BrakeAssist = :brakeassist,
                PowerSteering = :powersteering,
                DriverAirbag = :driverairbag,
                PassengerAirbag = :passengerairbag,
                PowerWindows = :powerwindow,
                CDPlayer = :cdplayer,
                CentralLocking = :centrallocking,
                CrashSensor = :crashcensor,
                LeatherSeats = :leatherseats
            WHERE id = :id";
    $query = $dbh->prepare($sql);
    $query->execute(array(
        ':vehicletitle' => trim($_POST['vehicletitle'] ?? ''),
        ':brand' => intval($_POST['brandname'] ?? 0),
        ':vehicleoverview' => trim($_POST['vehicalorcview'] ?? ''),
        ':priceperday' => intval($_POST['priceperday'] ?? 0),
        ':fueltype' => trim($_POST['fueltype'] ?? 'Petrol'),
        ':modelyear' => intval($_POST['modelyear'] ?? 2024),
        ':seatingcapacity' => intval($_POST['seatingcapacity'] ?? 5),
        ':bodytype' => trim($_POST['bodytype'] ?? 'SUV'),
        ':transmission' => trim($_POST['transmission'] ?? 'Manual'),
        ':mileage' => trim($_POST['mileage'] ?? '18.0 km/l'),
        ':city' => trim($_POST['city'] ?? 'Bengaluru'),
        ':securitydeposit' => intval($_POST['securitydeposit'] ?? 3000),
        ':freekms' => intval($_POST['freekms'] ?? 250),
        ':extrakmrate' => intval($_POST['extrakmrate'] ?? 12),
        ':regno' => trim($_POST['registrationno'] ?? ''),
        ':isfeatured' => isset($_POST['isfeatured']) ? 1 : 0,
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
        ':id' => $id,
    ));
    $msg = "Vehicle details updated successfully.";
}

$stmt = $dbh->prepare("SELECT v.*, b.BrandName, b.id AS bid FROM tblvehicles v JOIN tblbrands b ON b.id = v.VehiclesBrand WHERE v.id = :id LIMIT 1");
$stmt->execute(array(':id' => $id));
$result = $stmt->fetch(PDO::FETCH_OBJ);
$brands = $dbh->query("SELECT id, BrandName FROM tblbrands ORDER BY BrandName ASC")->fetchAll(PDO::FETCH_OBJ);
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
  <title>Ryde India | Edit Vehicle</title>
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
          <h2 class="page-title">Edit Vehicle Info</h2>
          <?php if ($msg) { ?><div class="succWrap"><strong>SUCCESS:</strong> <?php echo e($msg); ?></div><?php } ?>
          <?php if ($result) { ?>
          <form method="post" class="form-horizontal">
            <div class="panel panel-default">
              <div class="panel-heading">Basic &amp; Indian Tariff Info</div>
              <div class="panel-body">
                <div class="form-group">
                  <label class="col-sm-2 control-label">Vehicle Title *</label>
                  <div class="col-sm-4"><input type="text" name="vehicletitle" class="form-control" value="<?php echo e($result->VehiclesTitle); ?>" required></div>
                  <label class="col-sm-2 control-label">Brand *</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="brandname" required>
                      <?php foreach ($brands as $b) { ?>
                        <option value="<?php echo (int)$b->id; ?>" <?php echo ((int)$b->id === (int)$result->bid) ? 'selected' : ''; ?>><?php echo e($b->BrandName); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Overview *</label>
                  <div class="col-sm-10"><textarea class="form-control" name="vehicalorcview" rows="3" required><?php echo e($result->VehiclesOverview); ?></textarea></div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Price / Day (₹ INR) *</label>
                  <div class="col-sm-4"><input type="number" name="priceperday" class="form-control" value="<?php echo (int)$result->PricePerDay; ?>" required></div>
                  <label class="col-sm-2 control-label">Fuel Type *</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="fueltype" required>
                      <?php foreach (array('Petrol', 'Diesel', 'CNG', 'Electric') as $ft) { ?>
                        <option value="<?php echo e($ft); ?>" <?php echo ($result->FuelType === $ft) ? 'selected' : ''; ?>><?php echo e($ft); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Segment</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="bodytype">
                      <?php foreach (vehicleBodyTypes() as $bt) { ?>
                        <option value="<?php echo e($bt); ?>" <?php echo (($result->BodyType ?? 'SUV') === $bt) ? 'selected' : ''; ?>><?php echo e($bt); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <label class="col-sm-2 control-label">Transmission</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="transmission">
                      <?php foreach (vehicleTransmissions() as $tr) { ?>
                        <option value="<?php echo e($tr); ?>" <?php echo (($result->Transmission ?? 'Manual') === $tr) ? 'selected' : ''; ?>><?php echo e($tr); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Hub City</label>
                  <div class="col-sm-4">
                    <select class="form-control" name="city">
                      <?php foreach (indianCities() as $c) { ?>
                        <option value="<?php echo e($c); ?>" <?php echo (($result->City ?? 'Bengaluru') === $c) ? 'selected' : ''; ?>><?php echo e($c); ?></option>
                      <?php } ?>
                    </select>
                  </div>
                  <label class="col-sm-2 control-label">Mileage / Range</label>
                  <div class="col-sm-4"><input type="text" name="mileage" class="form-control" value="<?php echo e($result->Mileage ?: '18.0 km/l'); ?>"></div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Model Year *</label>
                  <div class="col-sm-4"><input type="number" name="modelyear" class="form-control" value="<?php echo (int)$result->ModelYear; ?>" required></div>
                  <label class="col-sm-2 control-label">Seating Capacity *</label>
                  <div class="col-sm-4"><input type="number" name="seatingcapacity" class="form-control" value="<?php echo (int)$result->SeatingCapacity; ?>" required></div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Security Deposit (₹)</label>
                  <div class="col-sm-4"><input type="number" name="securitydeposit" class="form-control" value="<?php echo (int)($result->SecurityDeposit ?? 3000); ?>"></div>
                  <label class="col-sm-2 control-label">Free Kms / Day</label>
                  <div class="col-sm-4"><input type="number" name="freekms" class="form-control" value="<?php echo (int)($result->FreeKmsPerDay ?? 250); ?>"></div>
                </div>

                <div class="form-group">
                  <label class="col-sm-2 control-label">Extra Km Rate (₹/km)</label>
                  <div class="col-sm-4"><input type="number" name="extrakmrate" class="form-control" value="<?php echo (int)($result->ExtraKmRate ?? 12); ?>"></div>
                  <label class="col-sm-2 control-label">Registration Series</label>
                  <div class="col-sm-4"><input type="text" name="registrationno" class="form-control" value="<?php echo e($result->RegistrationNo ?? ''); ?>"></div>
                </div>

                <div class="form-group">
                  <div class="col-sm-offset-2 col-sm-10">
                    <label class="checkbox-inline"><input type="checkbox" name="isfeatured" value="1" <?php echo !empty($result->IsFeatured) ? 'checked' : ''; ?>> Feature on Homepage</label>
                  </div>
                </div>

                <div class="hr-dashed"></div>
                <h4><b>Vehicle Images</b></h4>
                <div class="row">
                  <?php for ($i = 1; $i <= 5; $i++) {
                      $col = 'Vimage' . $i;
                      $val = $result->$col ?? '';
                  ?>
                  <div class="col-sm-4" style="margin-bottom:16px;">
                    <strong>Image <?php echo $i; ?></strong><br>
                    <?php if ($val !== '') { ?>
                      <img src="img/vehicleimages/<?php echo e($val); ?>" style="width:100%; max-width:260px; height:150px; object-fit:cover; border:1px solid #ddd; margin:6px 0;"><br>
                    <?php } else { ?>
                      <div style="padding:18px; background:#f8fafc; border:1px dashed #ccc; margin:6px 0;">Not uploaded</div>
                    <?php } ?>
                    <a href="changeimage<?php echo $i; ?>.php?imgid=<?php echo (int)$result->id; ?>" class="btn btn-xs btn-default">Change Image <?php echo $i; ?></a>
                  </div>
                  <?php } ?>
                </div>
              </div>
            </div>

            <div class="panel panel-default">
              <div class="panel-heading">Accessories &amp; Safety</div>
              <div class="panel-body">
                <?php
                $accMap = array(
                    'airconditioner' => array('Air Conditioner', $result->AirConditioner),
                    'powerdoorlocks' => array('Power Door Locks', $result->PowerDoorLocks),
                    'antilockbrakingsys' => array('AntiLock Braking System (ABS)', $result->AntiLockBrakingSystem),
                    'brakeassist' => array('Brake Assist', $result->BrakeAssist),
                    'powersteering' => array('Power Steering', $result->PowerSteering),
                    'driverairbag' => array('Driver Airbag', $result->DriverAirbag),
                    'passengerairbag' => array('Passenger Airbag', $result->PassengerAirbag),
                    'powerwindow' => array('Power Windows', $result->PowerWindows),
                    'cdplayer' => array('Infotainment / Audio', $result->CDPlayer),
                    'centrallocking' => array('Central Locking', $result->CentralLocking),
                    'crashcensor' => array('Crash Sensor', $result->CrashSensor),
                    'leatherseats' => array('Leather / Premium Seats', $result->LeatherSeats),
                );
                ?>
                <div class="row">
                  <?php foreach ($accMap as $fieldName => $meta) { ?>
                  <div class="col-sm-3" style="margin-bottom:10px;">
                    <label class="checkbox-inline">
                      <input type="checkbox" name="<?php echo e($fieldName); ?>" value="1" <?php echo ((int)$meta[1] === 1) ? 'checked' : ''; ?>> <?php echo e($meta[0]); ?>
                    </label>
                  </div>
                  <?php } ?>
                </div>
                <div class="hr-dashed"></div>
                <button class="btn btn-primary" name="submit" type="submit">Save Vehicle Changes</button>
              </div>
            </div>
          </form>
          <?php } else { ?>
            <div class="alert alert-warning">Vehicle not found.</div>
          <?php } ?>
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
