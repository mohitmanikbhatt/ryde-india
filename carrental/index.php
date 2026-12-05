<?php
session_start();
include('includes/config.php');
error_reporting(0);

$pageTitle = 'Ryde India | Self-Drive & Chauffeur Car Rentals in India';

$brandsStmt = $dbh->query("SELECT id, BrandName FROM tblbrands ORDER BY BrandName ASC");
$brands = $brandsStmt ? $brandsStmt->fetchAll(PDO::FETCH_OBJ) : array();

$vehSql = "SELECT v.*, b.BrandName FROM tblvehicles v JOIN tblbrands b ON b.id = v.VehiclesBrand ORDER BY v.IsFeatured DESC, v.PricePerDay ASC";
$vehStmt = $dbh->query($vehSql);
$vehicles = $vehStmt ? $vehStmt->fetchAll(PDO::FETCH_OBJ) : array();

$cities = indianCities();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php include('includes/head.php'); ?>
</head>
<body>

<?php include('includes/colorswitcher.php'); ?>
<?php include('includes/header.php'); ?>

<!-- Cinematic Hero Banner + Ambient Ken Burns + Floating Orbs -->
<section class="ryde-hero">
  <div class="ryde-hero-bg"></div>
  <div class="ryde-hero-overlay"></div>
  <div class="ryde-hero-orb orb-1"></div>
  <div class="ryde-hero-orb orb-2"></div>

  <div class="container">
    <div class="row" style="display:flex; flex-wrap:wrap; align-items:center;">
      <div class="col-md-7" style="margin-bottom:28px;">
        <div class="ryde-hero-badge ryde-hero-stagger d1">
          <span class="ryde-pulse-dot"></span>
          <span>10+ Indian Cities &bull; FASTag &amp; 24x7 RSA Included</span>
        </div>
        <h1 class="ryde-hero-stagger d2">Drive India Your Way.<br>Rentals from <span><?php echo formatINR(1299); ?>/day</span></h1>
        <p class="ryde-hero-sub ryde-hero-stagger d3">
          Choose from sanitized hatchbacks, executive sedans, 4x4 SUVs, 7-seater family MPVs, and long-range EVs across Bengaluru, Mumbai, Delhi NCR, Goa, Hyderabad &amp; more.
        </p>
        <div class="ryde-hero-trust ryde-hero-stagger d4">
          <div class="ryde-hero-trust-item"><i class="fa fa-check-circle"></i> Zero Hidden Charges</div>
          <div class="ryde-hero-trust-item"><i class="fa fa-check-circle"></i> Self-Drive or Chauffeur</div>
          <div class="ryde-hero-trust-item"><i class="fa fa-check-circle"></i> 10% Off 7+ Day Trips</div>
        </div>
      </div>

      <div class="col-md-5 ryde-hero-stagger d5">
        <div class="ryde-search-card">
          <h3>Find Your Ideal Indian Car</h3>
          <p class="ryde-search-sub">Instant availability across major hubs &amp; airports</p>
          <form action="search-carresult.php" method="get">
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="hero-city">Pickup City</label>
                  <select name="city" id="hero-city" class="form-control">
                    <option value="">All Indian Cities</option>
                    <?php foreach ($cities as $c) { ?>
                      <option value="<?php echo e($c); ?>"><?php echo e($c); ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="hero-brand">Brand</label>
                  <select name="brand" id="hero-brand" class="form-control">
                    <option value="">All Brands</option>
                    <?php foreach ($brands as $b) { ?>
                      <option value="<?php echo (int)$b->id; ?>"><?php echo e($b->BrandName); ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="hero-body">Segment</label>
                  <select name="bodytype" id="hero-body" class="form-control">
                    <option value="">All Segments</option>
                    <?php foreach (vehicleBodyTypes() as $bt) { ?>
                      <option value="<?php echo e($bt); ?>"><?php echo e($bt); ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label for="hero-fuel">Fuel Type</label>
                  <select name="fueltype" id="hero-fuel" class="form-control">
                    <option value="">Any Fuel</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="CNG">CNG</option>
                    <option value="Electric">Electric (EV)</option>
                  </select>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-block" style="margin-top:6px;">
              <i class="fa fa-search" aria-hidden="true"></i> Search Available Cars
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Infinite Brand & Trust Marquee -->
<div class="ryde-marquee-band">
  <div class="ryde-marquee-track">
    <?php
    $marqueeItems = array(
        'Maruti Suzuki', 'Tata Motors EV', 'Mahindra 4x4', 'Hyundai India',
        'Toyota Hycross & Fortuner', 'Kia India', 'Honda e:HEV Hybrid',
        'FASTag Pre-Enabled', '24x7 Pan-India RSA', 'Instant UPI Deposit Refund'
    );
    for ($loop = 0; $loop < 2; $loop++) {
        foreach ($marqueeItems as $mItem) {
    ?>
      <span class="ryde-marquee-item"><i class="fa fa-star"></i> <?php echo e($mItem); ?></span>
    <?php }
    } ?>
  </div>
</div>

<!-- Indian Fleet Showcase -->
<section class="ryde-section-pad ryde-bg-light">
  <div class="container">
    <div class="ryde-section-title" data-ryde-reveal>
      <span class="ryde-section-eyebrow">Curated Indian Fleet</span>
      <h2>Popular Cars at <span>Transparent INR</span> Rates</h2>
      <p>Every vehicle includes 250–300 free km/day, active FASTag, comprehensive insurance, and 24x7 roadside assistance.</p>
    </div>

    <div class="ryde-filter-pills" id="fleetFilterPills" data-ryde-reveal data-ryde-delay="80">
      <button type="button" class="ryde-filter-pill active" data-filter="all">All Cars (<?php echo count($vehicles); ?>)</button>
      <button type="button" class="ryde-filter-pill" data-filter="Hatchback">Hatchbacks</button>
      <button type="button" class="ryde-filter-pill" data-filter="Sedan">Sedans</button>
      <button type="button" class="ryde-filter-pill" data-filter="SUV">SUVs &amp; 4x4</button>
      <button type="button" class="ryde-filter-pill" data-filter="MPV">7-Seater MPVs</button>
      <button type="button" class="ryde-filter-pill" data-filter="evcng">Electric &amp; CNG</button>
    </div>

    <div class="row ryde-flex-row" id="fleetGrid">
      <?php if (count($vehicles) > 0) {
          $cardIndex = 0;
          foreach ($vehicles as $v) {
              $bodyType = !empty($v->BodyType) ? $v->BodyType : 'SUV';
              $transmission = !empty($v->Transmission) ? $v->Transmission : 'Manual';
              $mileage = !empty($v->Mileage) ? $v->Mileage : '18.0 km/l';
              $city = !empty($v->City) ? $v->City : 'Bengaluru';
              $freeKms = !empty($v->FreeKmsPerDay) ? (int)$v->FreeKmsPerDay : 250;
              $isEvOrCng = in_array($v->FuelType, array('Electric', 'CNG'), true) ? '1' : '0';
              $imgPath = getVehicleImagePath($v->Vimage1);
              $delay = ($cardIndex % 3) * 90;
              $cardIndex++;
      ?>
      <div class="col-md-4 col-sm-6 ryde-fleet-item"
           data-body="<?php echo e($bodyType); ?>"
           data-evcng="<?php echo $isEvOrCng; ?>"
           data-ryde-reveal="scale"
           data-ryde-delay="<?php echo $delay; ?>">
        <div class="ryde-car-card">
          <div class="ryde-car-media">
            <a href="vehical-details.php?vhid=<?php echo (int)$v->id; ?>">
              <img src="<?php echo e($imgPath); ?>" alt="<?php echo e($v->BrandName . ' ' . $v->VehiclesTitle); ?>">
            </a>
            <div class="ryde-badge-row">
              <span class="ryde-badge <?php echo $v->FuelType === 'Electric' ? 'ev' : ''; ?>">
                <?php echo e($bodyType); ?> &bull; <?php echo e($v->ModelYear); ?>
              </span>
              <span class="ryde-badge city">
                <i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo e($city); ?>
              </span>
            </div>
          </div>

          <div class="ryde-car-body">
            <div class="ryde-car-top">
              <div>
                <div class="ryde-car-brand"><?php echo e($v->BrandName); ?></div>
                <h4 class="ryde-car-title">
                  <a href="vehical-details.php?vhid=<?php echo (int)$v->id; ?>"><?php echo e($v->VehiclesTitle); ?></a>
                </h4>
              </div>
              <div class="ryde-car-price">
                <strong><?php echo formatINR($v->PricePerDay); ?></strong>
                <span>per day</span>
              </div>
            </div>

            <div class="ryde-car-specs">
              <div class="ryde-spec-item"><i class="fa fa-tint"></i> <?php echo e($v->FuelType); ?></div>
              <div class="ryde-spec-item"><i class="fa fa-cogs"></i> <?php echo e($transmission); ?></div>
              <div class="ryde-spec-item"><i class="fa fa-users"></i> <?php echo (int)$v->SeatingCapacity; ?> Seats</div>
              <div class="ryde-spec-item"><i class="fa fa-tachometer"></i> <?php echo e($mileage); ?></div>
            </div>

            <p class="ryde-car-desc"><?php echo e(mb_strimwidth((string)$v->VehiclesOverview, 0, 95, '...')); ?></p>

            <div class="ryde-car-footer">
              <span class="ryde-km-tag"><?php echo $freeKms; ?> km/day free</span>
              <a href="vehical-details.php?vhid=<?php echo (int)$v->id; ?>" class="btn ryde-btn-sm">
                Book Now <i class="fa fa-angle-right" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php }
      } else { ?>
        <div class="col-md-12 text-center">
          <p>No vehicles listed yet. Please import <code>sqlfile/carrental.sql</code> or add vehicles in the Admin Console.</p>
        </div>
      <?php } ?>
    </div>

    <div class="text-center" style="margin-top:16px;" data-ryde-reveal>
      <a href="car-listing.php" class="btn outline">Explore Full Fleet &amp; Advanced Filters <i class="fa fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- 3-Step Animated How It Works -->
<section class="ryde-steps-section">
  <div class="container">
    <div class="ryde-section-title" data-ryde-reveal>
      <span class="ryde-section-eyebrow" style="background:rgba(255,255,255,0.1); color:#fde68a;">3-Minute Booking</span>
      <h2>Hit the Highway in <span>3 Simple Steps</span></h2>
      <p>Seamless digital reservation with upfront INR billing and instant GST tax invoices.</p>
    </div>
    <div class="row ryde-flex-row">
      <div class="col-md-4" data-ryde-reveal data-ryde-delay="0">
        <div class="ryde-step-card">
          <div class="ryde-step-num">01</div>
          <h5>Pick Your Indian Car</h5>
          <p>Filter by city, transmission, fuel (Petrol, Diesel, CNG, EV), and compare transparent daily tariffs with live 7+/15+ day discounts.</p>
        </div>
      </div>
      <div class="col-md-4" data-ryde-reveal data-ryde-delay="120">
        <div class="ryde-step-card">
          <div class="ryde-step-num">02</div>
          <h5>Choose Self-Drive or Chauffeur</h5>
          <p>Verify your Indian Driving License &amp; Aadhaar once in your profile, or select a Chauffeur-Driven ride with ₹0 security deposit.</p>
        </div>
      </div>
      <div class="col-md-4" data-ryde-reveal data-ryde-delay="240">
        <div class="ryde-step-card">
          <div class="ryde-step-num">03</div>
          <h5>Unlock &amp; Drive with FASTag</h5>
          <p>Pick up your sanitized vehicle at the city hub or airport, cruise through highway tolls with active FASTag, and get instant UPI deposit refunds.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Ryde India -->
<section class="ryde-section-pad">
  <div class="container">
    <div class="ryde-section-title" data-ryde-reveal>
      <span class="ryde-section-eyebrow">The Ryde Advantage</span>
      <h2>Built for Indian Roads &amp; <span>Peace of Mind</span></h2>
      <p>From city errands to Himalayan and coastal road trips, we take care of compliance, tolls, and support.</p>
    </div>
    <div class="row ryde-flex-row">
      <div class="col-md-3 col-sm-6" data-ryde-reveal data-ryde-delay="0">
        <div class="ryde-feature-card">
          <div class="ryde-feature-icon"><i class="fa fa-inr"></i></div>
          <h5>Transparent INR Billing</h5>
          <p>Clear daily tariff, 5% GST invoice, weekly discounts (up to 15% off), and zero surprise surcharges.</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-ryde-reveal data-ryde-delay="90">
        <div class="ryde-feature-card">
          <div class="ryde-feature-icon"><i class="fa fa-road"></i></div>
          <h5>FASTag &amp; GPS Ready</h5>
          <p>Skip toll queues across National Highways with pre-activated FASTag and live GPS safety telemetry.</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-ryde-reveal data-ryde-delay="180">
        <div class="ryde-feature-card">
          <div class="ryde-feature-icon"><i class="fa fa-life-ring"></i></div>
          <h5>24x7 Pan-India RSA</h5>
          <p>Round-the-clock roadside assistance, tyre &amp; battery backup, and replacement vehicle support.</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6" data-ryde-reveal data-ryde-delay="270">
        <div class="ryde-feature-card">
          <div class="ryde-feature-icon"><i class="fa fa-bolt"></i></div>
          <h5>Instant UPI Refund</h5>
          <p>Quick Aadhaar + Driving License verification and 24-hour refundable deposit settlement via UPI.</p>
        </div>
      </div>
    </div>

    <div style="margin-top:34px; text-align:center;" data-ryde-reveal>
      <h5 style="font-size:14px; font-weight:800; color:#475569; letter-spacing:0.1em; margin-bottom:10px;">AVAILABLE HUBS ACROSS INDIA</h5>
      <div class="ryde-cities-wrap">
        <?php foreach ($cities as $c) { ?>
          <a href="search-carresult.php?city=<?php echo urlencode($c); ?>" class="ryde-city-chip">
            <i class="fa fa-map-marker" style="color:#e11d48;"></i> <?php echo e($c); ?>
          </a>
        <?php } ?>
      </div>
    </div>
  </div>
</section>

<!-- Fun Facts with Animated Count-Up -->
<section class="fun-facts-section">
  <div class="container div_zindex">
    <div class="row">
      <div class="col-lg-3 col-xs-6 col-sm-3" data-ryde-reveal data-ryde-delay="0">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-map-marker" aria-hidden="true"></i><span data-ryde-count="10" data-ryde-suffix="+">10+</span></h2>
            <p>Indian Cities Covered</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3" data-ryde-reveal data-ryde-delay="90">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-car" aria-hidden="true"></i><span data-ryde-count="<?php echo max(13, count($vehicles)); ?>" data-ryde-suffix="+"><?php echo max(13, count($vehicles)); ?>+</span></h2>
            <p>Verified Fleet Models</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3" data-ryde-reveal data-ryde-delay="180">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-shield" aria-hidden="true"></i><span data-ryde-count="100" data-ryde-suffix="%">100%</span></h2>
            <p>FASTag &amp; Insured</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3" data-ryde-reveal data-ryde-delay="270">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-user-circle-o" aria-hidden="true"></i><span data-ryde-count="15000" data-ryde-suffix="+">15,000+</span></h2>
            <p>Happy Indian Trips</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<!-- Testimonials -->
<section class="section-padding testimonial-section parallex-bg">
  <div class="container div_zindex">
    <div class="section-header white-text text-center" data-ryde-reveal>
      <h2>Trusted by <span>Indian Travellers</span></h2>
    </div>
    <div class="row" data-ryde-reveal data-ryde-delay="120">
      <div id="testimonial-slider">
        <?php
        $tid = 1;
        $tSql = "SELECT t.Testimonial, u.FullName, u.City FROM tbltestimonial t JOIN tblusers u ON t.UserEmail = u.EmailId WHERE t.status = :tid ORDER BY t.id DESC";
        $tQuery = $dbh->prepare($tSql);
        $tQuery->bindParam(':tid', $tid, PDO::PARAM_INT);
        $tQuery->execute();
        $tResults = $tQuery->fetchAll(PDO::FETCH_OBJ);
        if ($tQuery->rowCount() > 0) {
            foreach ($tResults as $tr) {
        ?>
        <div class="testimonial-m">
          <div class="testimonial-img"><img src="assets/images/cat-profile.png" alt="Customer" /></div>
          <div class="testimonial-content">
            <div class="testimonial-heading">
              <h5><?php echo e($tr->FullName); ?><?php echo !empty($tr->City) ? ' &bull; ' . e($tr->City) : ''; ?></h5>
              <p><?php echo e($tr->Testimonial); ?></p>
            </div>
          </div>
        </div>
        <?php }
        } ?>
      </div>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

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
<script>
(function($) {
  $('#fleetFilterPills').on('click', '.ryde-filter-pill', function() {
    var filter = $(this).data('filter');
    $('#fleetFilterPills .ryde-filter-pill').removeClass('active');
    $(this).addClass('active');

    var items = $('.ryde-fleet-item');
    items.addClass('is-filtering-out');

    setTimeout(function() {
      items.each(function() {
        var $el = $(this);
        var body = $el.data('body');
        var evcng = String($el.data('evcng'));
        var show = (filter === 'all') || (filter === 'evcng' && evcng === '1') || (body === filter);
        if (show) {
          $el.css('display', 'flex').removeClass('is-filtering-out').addClass('is-visible');
        } else {
          $el.css('display', 'none');
        }
      });
    }, 180);
  });
})(jQuery);
</script>
</body>
</html>
