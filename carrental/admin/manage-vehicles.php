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
if (isset($_REQUEST['del'])) {
    $delid = intval($_GET['del']);
    $sql = "DELETE FROM tblvehicles WHERE id = :delid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':delid', $delid, PDO::PARAM_INT);
    if ($query->execute()) {
        $msg = "Vehicle record deleted successfully.";
    } else {
        $error = "Unable to delete vehicle record.";
    }
}
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
  <title>Ryde India | Manage Fleet</title>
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
            <div class="clearfix" style="margin-bottom:16px;">
              <h2 class="page-title pull-left" style="margin:0;">Manage Indian Fleet</h2>
              <a href="post-avehical.php" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Add New Vehicle</a>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading">Active Fleet Details</div>
              <div class="panel-body">
                <?php if ($error) { ?><div class="errorWrap"><strong>ERROR:</strong> <?php echo e($error); ?></div><?php } elseif ($msg) { ?><div class="succWrap"><strong>SUCCESS:</strong> <?php echo e($msg); ?></div><?php } ?>
                <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Vehicle</th>
                      <th>Brand</th>
                      <th>Segment</th>
                      <th>Hub City</th>
                      <th>Price / Day (₹)</th>
                      <th>Fuel / Gearbox</th>
                      <th>Year</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sql = "SELECT v.*, b.BrandName FROM tblvehicles v JOIN tblbrands b ON b.id = v.VehiclesBrand ORDER BY v.id DESC";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    $cnt = 1;
                    foreach ($results as $result) {
                    ?>
                    <tr>
                      <td><?php echo $cnt; ?></td>
                      <td>
                        <strong><?php echo e($result->VehiclesTitle); ?></strong>
                        <?php if (!empty($result->RegistrationNo)) { ?><br><small class="text-muted"><?php echo e($result->RegistrationNo); ?></small><?php } ?>
                      </td>
                      <td><?php echo e($result->BrandName); ?></td>
                      <td><?php echo e($result->BodyType ?: 'SUV'); ?></td>
                      <td><?php echo e($result->City ?: 'Bengaluru'); ?></td>
                      <td><strong><?php echo formatINR($result->PricePerDay); ?></strong></td>
                      <td><?php echo e($result->FuelType . ' / ' . ($result->Transmission ?: 'Manual')); ?></td>
                      <td><?php echo e($result->ModelYear); ?></td>
                      <td>
                        <a href="edit-vehicle.php?id=<?php echo (int)$result->id; ?>" title="Edit"><i class="fa fa-edit"></i></a>&nbsp;&nbsp;
                        <a href="manage-vehicles.php?del=<?php echo (int)$result->id; ?>" onclick="return confirm('Delete this vehicle from fleet?');" title="Delete"><i class="fa fa-close text-danger"></i></a>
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
