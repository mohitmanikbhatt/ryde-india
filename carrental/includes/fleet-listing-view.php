<?php
/**
 * Shared vehicle listing + advanced filter view for car-listing.php and search-carresult.php.
 */

$fBrand = isset($_REQUEST['brand']) && is_numeric($_REQUEST['brand']) ? (int)$_REQUEST['brand'] : 0;
$fFuel = trim((string)($_REQUEST['fueltype'] ?? ''));
if ($fFuel === 'Select Fuel Type') {
    $fFuel = '';
}
$fBody = trim((string)($_REQUEST['bodytype'] ?? ''));
$fTrans = trim((string)($_REQUEST['transmission'] ?? ''));
$fCity = trim((string)($_REQUEST['city'] ?? ''));
$fSeats = isset($_REQUEST['seats']) && is_numeric($_REQUEST['seats']) ? (int)$_REQUEST['seats'] : 0;
$fMaxPrice = isset($_REQUEST['maxprice']) && is_numeric($_REQUEST['maxprice']) ? (int)$_REQUEST['maxprice'] : 0;
$fQuery = trim((string)($_REQUEST['q'] ?? ''));
$fSort = trim((string)($_REQUEST['sort'] ?? 'featured'));

$where = array('1=1');
$params = array();

if ($fBrand > 0) {
    $where[] = 'v.VehiclesBrand = :brand';
    $params[':brand'] = $fBrand;
}
if ($fFuel !== '') {
    $where[] = 'v.FuelType = :fueltype';
    $params[':fueltype'] = $fFuel;
}
if ($fBody !== '') {
    $where[] = 'v.BodyType = :bodytype';
    $params[':bodytype'] = $fBody;
}
if ($fTrans !== '') {
    $where[] = 'v.Transmission = :transmission';
    $params[':transmission'] = $fTrans;
}
if ($fCity !== '') {
    $where[] = 'v.City = :city';
    $params[':city'] = $fCity;
}
if ($fSeats > 0) {
    $where[] = 'v.SeatingCapacity >= :seats';
    $params[':seats'] = $fSeats;
}
if ($fMaxPrice > 0) {
    $where[] = 'v.PricePerDay <= :maxprice';
    $params[':maxprice'] = $fMaxPrice;
}
if ($fQuery !== '') {
    $where[] = '(v.VehiclesTitle LIKE :kw OR b.BrandName LIKE :kw OR v.City LIKE :kw OR v.BodyType LIKE :kw OR v.FuelType LIKE :kw)';
    $params[':kw'] = '%' . $fQuery . '%';
}

switch ($fSort) {
    case 'price_asc':
        $orderBy = 'v.PricePerDay ASC';
        break;
    case 'price_desc':
        $orderBy = 'v.PricePerDay DESC';
        break;
    case 'newest':
        $orderBy = 'v.ModelYear DESC, v.id DESC';
        break;
    default:
        $orderBy = 'v.IsFeatured DESC, v.PricePerDay ASC';
        break;
}

$sql = "SELECT v.*, b.BrandName, b.id AS bid
        FROM tblvehicles v
        JOIN tblbrands b ON b.id = v.VehiclesBrand
        WHERE " . implode(' AND ', $where) . "
        ORDER BY " . $orderBy;
$stmt = $dbh->prepare($sql);
$stmt->execute($params);
$vehicles = $stmt->fetchAll(PDO::FETCH_OBJ);
$totalCount = count($vehicles);

$allBrands = $dbh->query("SELECT id, BrandName FROM tblbrands ORDER BY BrandName ASC")->fetchAll(PDO::FETCH_OBJ);
$recentCars = $dbh->query("SELECT v.id, v.VehiclesTitle, v.PricePerDay, v.Vimage1, v.City, b.BrandName FROM tblvehicles v JOIN tblbrands b ON b.id = v.VehiclesBrand ORDER BY v.id DESC LIMIT 4")->fetchAll(PDO::FETCH_OBJ);
?>

<section class="page-header listing_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1><?php echo $fCity !== '' ? 'Cars in ' . e($fCity) : 'Indian Car Fleet'; ?></h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li>Car Listing</li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<section class="listing-page">
  <div class="container">
    <div class="row">
      <div class="col-md-9 col-md-push-3">
        <div class="result-sorting-wrapper" style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; border-radius:12px; padding:14px 20px; margin-bottom:24px;">
          <div class="sorting-count">
            <p style="margin:0;">
              <span><?php echo $totalCount; ?> Vehicle<?php echo $totalCount === 1 ? '' : 's'; ?> Available</span>
              <?php if ($fQuery !== '') { ?> for &ldquo;<?php echo e($fQuery); ?>&rdquo;<?php } ?>
            </p>
          </div>
          <form method="get" action="search-carresult.php" style="display:flex; align-items:center; gap:8px; margin:0;">
            <input type="hidden" name="brand" value="<?php echo $fBrand ?: ''; ?>">
            <input type="hidden" name="fueltype" value="<?php echo e($fFuel); ?>">
            <input type="hidden" name="bodytype" value="<?php echo e($fBody); ?>">
            <input type="hidden" name="transmission" value="<?php echo e($fTrans); ?>">
            <input type="hidden" name="city" value="<?php echo e($fCity); ?>">
            <input type="hidden" name="seats" value="<?php echo $fSeats ?: ''; ?>">
            <input type="hidden" name="maxprice" value="<?php echo $fMaxPrice ?: ''; ?>">
            <input type="hidden" name="q" value="<?php echo e($fQuery); ?>">
            <label for="sortSelect" style="margin:0; font-size:12px; font-weight:700; color:#64748b;">Sort:</label>
            <select id="sortSelect" name="sort" class="form-control input-sm" onchange="this.form.submit()" style="width:auto; min-width:170px;">
              <option value="featured" <?php echo $fSort === 'featured' ? 'selected' : ''; ?>>Featured First</option>
              <option value="price_asc" <?php echo $fSort === 'price_asc' ? 'selected' : ''; ?>>Price: Low to High (₹)</option>
              <option value="price_desc" <?php echo $fSort === 'price_desc' ? 'selected' : ''; ?>>Price: High to Low (₹)</option>
              <option value="newest" <?php echo $fSort === 'newest' ? 'selected' : ''; ?>>Newest Models</option>
            </select>
          </form>
        </div>

        <?php if ($totalCount > 0) {
            foreach ($vehicles as $result) {
                $bodyType = !empty($result->BodyType) ? $result->BodyType : 'SUV';
                $transmission = !empty($result->Transmission) ? $result->Transmission : 'Manual';
                $mileage = !empty($result->Mileage) ? $result->Mileage : '18.0 km/l';
                $city = !empty($result->City) ? $result->City : 'Bengaluru';
                $freeKms = !empty($result->FreeKmsPerDay) ? (int)$result->FreeKmsPerDay : 250;
                $deposit = isset($result->SecurityDeposit) ? (int)$result->SecurityDeposit : 3000;
        ?>
        <div class="ryde-list-card" data-ryde-reveal>
          <div class="ryde-list-card-img">
            <a href="vehical-details.php?vhid=<?php echo (int)$result->id; ?>">
              <img src="<?php echo e(getVehicleImagePath($result->Vimage1)); ?>" alt="<?php echo e($result->BrandName . ' ' . $result->VehiclesTitle); ?>">
            </a>
            <div class="ryde-badge-row">
              <span class="ryde-badge <?php echo $result->FuelType === 'Electric' ? 'ev' : ''; ?>"><?php echo e($bodyType); ?></span>
              <span class="ryde-badge city"><i class="fa fa-map-marker"></i> <?php echo e($city); ?></span>
            </div>
          </div>
          <div class="ryde-list-card-body">
            <div>
              <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
                <div>
                  <div class="ryde-car-brand"><?php echo e($result->BrandName); ?> &bull; <?php echo e($result->ModelYear); ?></div>
                  <h4 class="ryde-car-title" style="font-size:20px;">
                    <a href="vehical-details.php?vhid=<?php echo (int)$result->id; ?>"><?php echo e($result->VehiclesTitle); ?></a>
                  </h4>
                </div>
                <div class="ryde-car-price">
                  <strong style="font-size:22px; color:#e11d48;"><?php echo formatINR($result->PricePerDay); ?></strong>
                  <span>per day + GST</span>
                </div>
              </div>

              <ul class="ryde-spec-pills">
                <li><i class="fa fa-tint"></i> <?php echo e($result->FuelType); ?></li>
                <li><i class="fa fa-cogs"></i> <?php echo e($transmission); ?></li>
                <li><i class="fa fa-users"></i> <?php echo (int)$result->SeatingCapacity; ?> Seats</li>
                <li><i class="fa fa-tachometer"></i> <?php echo e($mileage); ?></li>
              </ul>

              <p style="font-size:13.5px; color:#475569; margin:8px 0 14px; line-height:1.55;">
                <?php echo e(mb_strimwidth((string)$result->VehiclesOverview, 0, 150, '...')); ?>
              </p>
            </div>

            <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:10px; border-top:1px solid #f1f5f9; padding-top:12px;">
              <div style="font-size:12px; color:#64748b; font-weight:600;">
                <span class="ryde-km-tag"><?php echo $freeKms; ?> km/day free</span>
                &nbsp;&bull;&nbsp; Deposit: <?php echo formatINR($deposit); ?>
              </div>
              <a href="vehical-details.php?vhid=<?php echo (int)$result->id; ?>" class="btn ryde-btn-sm">
                View &amp; Book <i class="fa fa-angle-right" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
        <?php }
        } else { ?>
        <div class="ryde-legal-doc text-center" style="padding:48px 24px;">
          <i class="fa fa-car" style="font-size:40px; color:#cbd5e1; margin-bottom:14px;"></i>
          <h4>No Matching Cars Found</h4>
          <p>Try clearing one of your filters or switching to another Indian hub.</p>
          <a href="car-listing.php" class="btn">Reset All Filters</a>
        </div>
        <?php } ?>
      </div>

      <!-- Sidebar Filters -->
      <aside class="col-md-3 col-md-pull-9">
        <div class="sidebar_widget" style="border-radius:14px; border:1px solid #e2e8f0; padding:20px;">
          <div class="widget_heading" style="margin-bottom:16px;">
            <h5><i class="fa fa-filter" aria-hidden="true"></i> Filter Indian Fleet</h5>
          </div>
          <div class="sidebar_filter">
            <form action="search-carresult.php" method="get">
              <div class="form-group">
                <label style="font-size:12px; font-weight:700; color:#475569;">Keyword</label>
                <input type="text" class="form-control" name="q" value="<?php echo e($fQuery); ?>" placeholder="e.g. Thar, Swift, EV">
              </div>

              <div class="form-group">
                <label style="font-size:12px; font-weight:700; color:#475569;">Pickup City</label>
                <select class="form-control" name="city">
                  <option value="">All Cities</option>
                  <?php foreach (indianCities() as $c) { ?>
                    <option value="<?php echo e($c); ?>" <?php echo $fCity === $c ? 'selected' : ''; ?>><?php echo e($c); ?></option>
                  <?php } ?>
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:12px; font-weight:700; color:#475569;">Brand</label>
                <select class="form-control" name="brand">
                  <option value="">All Brands</option>
                  <?php foreach ($allBrands as $b) { ?>
                    <option value="<?php echo (int)$b->id; ?>" <?php echo $fBrand === (int)$b->id ? 'selected' : ''; ?>><?php echo e($b->BrandName); ?></option>
                  <?php } ?>
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:12px; font-weight:700; color:#475569;">Segment</label>
                <select class="form-control" name="bodytype">
                  <option value="">All Segments</option>
                  <?php foreach (vehicleBodyTypes() as $bt) { ?>
                    <option value="<?php echo e($bt); ?>" <?php echo $fBody === $bt ? 'selected' : ''; ?>><?php echo e($bt); ?></option>
                  <?php } ?>
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:12px; font-weight:700; color:#475569;">Fuel Type</label>
                <select class="form-control" name="fueltype">
                  <option value="">All Fuel Types</option>
                  <?php foreach (array('Petrol', 'Diesel', 'CNG', 'Electric') as $ft) { ?>
                    <option value="<?php echo e($ft); ?>" <?php echo $fFuel === $ft ? 'selected' : ''; ?>><?php echo e($ft); ?></option>
                  <?php } ?>
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:12px; font-weight:700; color:#475569;">Transmission</label>
                <select class="form-control" name="transmission">
                  <option value="">Any Transmission</option>
                  <?php foreach (vehicleTransmissions() as $tr) { ?>
                    <option value="<?php echo e($tr); ?>" <?php echo $fTrans === $tr ? 'selected' : ''; ?>><?php echo e($tr); ?></option>
                  <?php } ?>
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:12px; font-weight:700; color:#475569;">Min Seats</label>
                <select class="form-control" name="seats">
                  <option value="">Any Seating</option>
                  <option value="4" <?php echo $fSeats === 4 ? 'selected' : ''; ?>>4+ Seater</option>
                  <option value="5" <?php echo $fSeats === 5 ? 'selected' : ''; ?>>5+ Seater</option>
                  <option value="7" <?php echo $fSeats === 7 ? 'selected' : ''; ?>>7 Seater Family</option>
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:12px; font-weight:700; color:#475569;">Max Budget / Day</label>
                <select class="form-control" name="maxprice">
                  <option value="">Any Budget</option>
                  <option value="1800" <?php echo $fMaxPrice === 1800 ? 'selected' : ''; ?>>Up to <?php echo formatINR(1800); ?></option>
                  <option value="2800" <?php echo $fMaxPrice === 2800 ? 'selected' : ''; ?>>Up to <?php echo formatINR(2800); ?></option>
                  <option value="4500" <?php echo $fMaxPrice === 4500 ? 'selected' : ''; ?>>Up to <?php echo formatINR(4500); ?></option>
                  <option value="7000" <?php echo $fMaxPrice === 7000 ? 'selected' : ''; ?>>Up to <?php echo formatINR(7000); ?></option>
                </select>
              </div>

              <div class="form-group" style="margin-bottom:8px;">
                <button type="submit" class="btn btn-block"><i class="fa fa-search" aria-hidden="true"></i> Apply Filters</button>
              </div>
              <div class="text-center">
                <a href="car-listing.php" style="font-size:12.5px; font-weight:700; color:#64748b;">Clear Filters</a>
              </div>
            </form>
          </div>
        </div>

        <div class="sidebar_widget" style="border-radius:14px; border:1px solid #e2e8f0; padding:20px;">
          <div class="widget_heading">
            <h5><i class="fa fa-car" aria-hidden="true"></i> Latest Additions</h5>
          </div>
          <div class="recent_addedcars">
            <ul>
              <?php foreach ($recentCars as $rc) { ?>
                <li class="gray-bg" style="border-radius:10px;">
                  <div class="recent_post_img">
                    <a href="vehical-details.php?vhid=<?php echo (int)$rc->id; ?>">
                      <img src="<?php echo e(getVehicleImagePath($rc->Vimage1)); ?>" alt="<?php echo e($rc->VehiclesTitle); ?>">
                    </a>
                  </div>
                  <div class="recent_post_title">
                    <a href="vehical-details.php?vhid=<?php echo (int)$rc->id; ?>"><?php echo e($rc->BrandName . ' ' . $rc->VehiclesTitle); ?></a>
                    <p class="widget_price"><?php echo formatINR($rc->PricePerDay); ?> / day</p>
                  </div>
                </li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>
