<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
    exit;
}

$regusers = (int)$dbh->query("SELECT COUNT(*) FROM tblusers")->fetchColumn();
$totalvehicle = (int)$dbh->query("SELECT COUNT(*) FROM tblvehicles")->fetchColumn();
$bookings = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking")->fetchColumn();
$brands = (int)$dbh->query("SELECT COUNT(*) FROM tblbrands")->fetchColumn();
$subscribers = (int)$dbh->query("SELECT COUNT(*) FROM tblsubscribers")->fetchColumn();
$queries = (int)$dbh->query("SELECT COUNT(*) FROM tblcontactusquery")->fetchColumn();
$testimonials = (int)$dbh->query("SELECT COUNT(*) FROM tbltestimonial")->fetchColumn();
$confirmedRev = (int)$dbh->query("SELECT COALESCE(SUM(TotalAmount), 0) FROM tblbooking WHERE Status = 1")->fetchColumn();

$pendingCount = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE Status = 0")->fetchColumn();
$confirmedCount = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE Status = 1")->fetchColumn();
$cancelledCount = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE Status = 2")->fetchColumn();

$segmentRows = $dbh->query("SELECT COALESCE(BodyType, 'SUV') AS seg, COUNT(*) AS cnt FROM tblvehicles GROUP BY seg")->fetchAll(PDO::FETCH_OBJ);
$recentBookings = $dbh->query("SELECT bk.id, bk.BookingNumber, bk.FromDate, bk.ToDate, bk.TotalAmount, bk.Status, bk.PickupLocation, u.FullName, v.VehiclesTitle, b.BrandName
    FROM tblbooking bk
    JOIN tblusers u ON u.EmailId = bk.userEmail
    JOIN tblvehicles v ON v.id = bk.VehicleId
    JOIN tblbrands b ON b.id = v.VehiclesBrand
    ORDER BY bk.id DESC LIMIT 6")->fetchAll(PDO::FETCH_OBJ);
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
  <title>Ryde India | Admin Dashboard</title>
  <link rel="stylesheet" href="css/font-awesome.min.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="css/bootstrap-select.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .panel { border-radius: 10px; overflow: hidden; transition: transform 0.25s cubic-bezier(0.22,1,0.36,1), box-shadow 0.25s ease; }
    .panel:hover { transform: translateY(-3px); box-shadow: 0 12px 26px rgba(15, 23, 42, 0.10); }
    .stat-panel-number { font-weight: 800; }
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
          <h2 class="page-title">Ryde India Operations Dashboard</h2>

          <div class="row">
            <div class="col-md-3">
              <div class="panel panel-default">
                <div class="panel-body bk-success text-light">
                  <div class="stat-panel text-center">
                    <div class="stat-panel-number h1"><?php echo formatINR($confirmedRev); ?></div>
                    <div class="stat-panel-title text-uppercase">Confirmed Revenue</div>
                  </div>
                </div>
                <a href="manage-bookings.php" class="block-anchor panel-footer text-center">Manage Bookings <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>

            <div class="col-md-3">
              <div class="panel panel-default">
                <div class="panel-body bk-info text-light">
                  <div class="stat-panel text-center">
                    <div class="stat-panel-number h1"><?php echo $bookings; ?> <small style="color:#fff; font-size:14px;">(<?php echo $pendingCount; ?> pending)</small></div>
                    <div class="stat-panel-title text-uppercase">Total Bookings</div>
                  </div>
                </div>
                <a href="manage-bookings.php" class="block-anchor panel-footer text-center">Full Detail <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>

            <div class="col-md-3">
              <div class="panel panel-default">
                <div class="panel-body bk-primary text-light">
                  <div class="stat-panel text-center">
                    <div class="stat-panel-number h1"><?php echo $totalvehicle; ?></div>
                    <div class="stat-panel-title text-uppercase">Indian Fleet Cars</div>
                  </div>
                </div>
                <a href="manage-vehicles.php" class="block-anchor panel-footer text-center">Manage Fleet <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>

            <div class="col-md-3">
              <div class="panel panel-default">
                <div class="panel-body bk-warning text-light">
                  <div class="stat-panel text-center">
                    <div class="stat-panel-number h1"><?php echo $regusers; ?></div>
                    <div class="stat-panel-title text-uppercase">Registered Users</div>
                  </div>
                </div>
                <a href="reg-users.php" class="block-anchor panel-footer text-center">View Users <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="panel panel-default">
                <div class="panel-body bk-primary text-light">
                  <div class="stat-panel text-center">
                    <div class="stat-panel-number h1"><?php echo $brands; ?></div>
                    <div class="stat-panel-title text-uppercase">Car Brands</div>
                  </div>
                </div>
                <a href="manage-brands.php" class="block-anchor panel-footer text-center">Manage Brands <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
            <div class="col-md-3">
              <div class="panel panel-default">
                <div class="panel-body bk-success text-light">
                  <div class="stat-panel text-center">
                    <div class="stat-panel-number h1"><?php echo $queries; ?></div>
                    <div class="stat-panel-title text-uppercase">Customer Queries</div>
                  </div>
                </div>
                <a href="manage-conactusquery.php" class="block-anchor panel-footer text-center">View Queries <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
            <div class="col-md-3">
              <div class="panel panel-default">
                <div class="panel-body bk-info text-light">
                  <div class="stat-panel text-center">
                    <div class="stat-panel-number h1"><?php echo $testimonials; ?></div>
                    <div class="stat-panel-title text-uppercase">Testimonials</div>
                  </div>
                </div>
                <a href="testimonials.php" class="block-anchor panel-footer text-center">Moderate <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
            <div class="col-md-3">
              <div class="panel panel-default">
                <div class="panel-body bk-warning text-light">
                  <div class="stat-panel text-center">
                    <div class="stat-panel-number h1"><?php echo $subscribers; ?></div>
                    <div class="stat-panel-title text-uppercase">Newsletter Subscribers</div>
                  </div>
                </div>
                <a href="manage-subscribers.php" class="block-anchor panel-footer text-center">View List <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
          </div>

          <!-- Charts Row -->
          <div class="row">
            <div class="col-md-6">
              <div class="panel panel-default">
                <div class="panel-heading">Booking Status Distribution</div>
                <div class="panel-body">
                  <div class="text-center">
                    <canvas id="bookingChart" height="160"></canvas>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="panel panel-default">
                <div class="panel-heading">Fleet Composition by Segment</div>
                <div class="panel-body">
                  <div class="text-center">
                    <canvas id="fleetChart" height="160"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Bookings -->
          <div class="panel panel-default">
            <div class="panel-heading">Recent Bookings</div>
            <div class="panel-body">
              <table class="table table-striped table-bordered">
                <thead>
                  <tr>
                    <th>Booking Ref</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Hub</th>
                    <th>Dates</th>
                    <th>Amount (₹)</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recentBookings as $rb) { ?>
                  <tr>
                    <td><strong><?php echo e($rb->BookingNumber ?: ('RYDE-' . $rb->id)); ?></strong></td>
                    <td><?php echo e($rb->FullName); ?></td>
                    <td><?php echo e($rb->BrandName . ' ' . $rb->VehiclesTitle); ?></td>
                    <td><?php echo e($rb->PickupLocation ?: 'Bengaluru'); ?></td>
                    <td><?php echo e($rb->FromDate . ' to ' . $rb->ToDate); ?></td>
                    <td><?php echo formatINR($rb->TotalAmount); ?></td>
                    <td>
                      <?php if ((int)$rb->Status === 1) { ?>
                        <span class="label label-success">Confirmed</span>
                      <?php } elseif ((int)$rb->Status === 2) { ?>
                        <span class="label label-danger">Cancelled</span>
                      <?php } else { ?>
                        <span class="label label-warning">Pending</span>
                      <?php } ?>
                    </td>
                    <td><a href="manage-bookings.php" class="btn btn-xs btn-primary">Manage</a></td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>

          <p class="text-center text-muted" style="margin:20px 0 10px; font-size:12.5px;">
            &copy; <?php echo date('Y'); ?> <strong>Mohit Manik Bhatt</strong> &mdash; Ryde India Car Rental Portal. Released under the <a href="../page.php?type=license" target="_blank">MIT License</a>.
          </p>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap-select.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/Chart.min.js"></script>
<script src="js/main.js"></script>
<script>
window.onload = function() {
  var bookingData = [
    { value: <?php echo $confirmedCount; ?>, color: "#059669", highlight: "#10b981", label: "Confirmed" },
    { value: <?php echo $pendingCount; ?>, color: "#d97706", highlight: "#f59e0b", label: "Pending" },
    { value: <?php echo $cancelledCount; ?>, color: "#e11d48", highlight: "#f43f5e", label: "Cancelled" }
  ];
  var ctx1 = document.getElementById("bookingChart").getContext("2d");
  new Chart(ctx1).Doughnut(bookingData, { responsive: true });

  var segColors = ["#2563eb", "#059669", "#d97706", "#e11d48", "#7c3aed"];
  var fleetData = [
    <?php
    $idx = 0;
    foreach ($segmentRows as $sr) {
        $col = array('#2563eb', '#059669', '#d97706', '#e11d48', '#7c3aed')[$idx % 5];
        echo "{ value: " . (int)$sr->cnt . ", color: '" . $col . "', label: " . json_encode($sr->seg) . " },";
        $idx++;
    }
    ?>
  ];
  var ctx2 = document.getElementById("fleetChart").getContext("2d");
  new Chart(ctx2).Pie(fleetData, { responsive: true });
};
</script>
</body>
</html>
