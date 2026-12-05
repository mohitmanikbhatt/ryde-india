<?php
$contactEmail = 'mohitmbhatt22@gmail.com';
$contactPhone = '+91 9458162649';
try {
    $cStmt = $dbh->query("SELECT EmailId, ContactNo FROM tblcontactusinfo LIMIT 1");
    $cRow = $cStmt ? $cStmt->fetch(PDO::FETCH_OBJ) : null;
    if ($cRow) {
        if (!empty($cRow->EmailId)) {
            $contactEmail = $cRow->EmailId;
        }
        if (!empty($cRow->ContactNo)) {
            $contactPhone = $cRow->ContactNo;
        }
    }
} catch (Exception $ex) {
}

$currentScript = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$currentPageType = isset($_GET['type']) ? $_GET['type'] : '';
$loggedInEmail = isset($_SESSION['login']) ? $_SESSION['login'] : '';
$loggedInName = '';

if ($loggedInEmail !== '') {
    $uStmt = $dbh->prepare("SELECT FullName FROM tblusers WHERE EmailId = :email LIMIT 1");
    $uStmt->execute(array(':email' => $loggedInEmail));
    $uObj = $uStmt->fetch(PDO::FETCH_OBJ);
    if ($uObj) {
        $loggedInName = $uObj->FullName;
        $_SESSION['fname'] = $loggedInName;
    }
}
?>
<header>
  <div class="default-header">
    <div class="container">
      <div class="row">
        <div class="col-sm-3 col-md-3">
          <div class="logo">
            <a href="index.php" class="ryde-brand-link">
              <span class="ryde-brand-mark"><i class="fa fa-car" aria-hidden="true"></i></span>
              <span class="ryde-brand-text">
                <span class="ryde-brand-name">RYDE<span>INDIA</span></span>
                <span class="ryde-brand-tag">Self-Drive &amp; Chauffeur</span>
              </span>
            </a>
          </div>
        </div>
        <div class="col-sm-9 col-md-9">
          <div class="header_info">
            <div class="header_widgets">
              <div class="circle_icon"><i class="fa fa-envelope" aria-hidden="true"></i></div>
              <p class="uppercase_text">Support Email</p>
              <a href="mailto:<?php echo e($contactEmail); ?>"><?php echo e($contactEmail); ?></a>
            </div>
            <div class="header_widgets">
              <div class="circle_icon"><i class="fa fa-phone" aria-hidden="true"></i></div>
              <p class="uppercase_text">24x7 Helpline</p>
              <a href="tel:<?php echo e(preg_replace('/\s+/', '', $contactPhone)); ?>"><?php echo e($contactPhone); ?></a>
            </div>
            <?php if ($loggedInEmail === '') { ?>
              <div class="login_btn">
                <a href="#loginform" class="btn btn-xs uppercase" data-toggle="modal" data-dismiss="modal">Login / Register</a>
              </div>
            <?php } else { ?>
              <div class="ryde-welcome-pill">
                <i class="fa fa-check-circle" aria-hidden="true"></i>
                <span>Namaste, <?php echo e($loggedInName ?: 'Traveller'); ?></span>
              </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <nav id="navigation_bar" class="navbar navbar-default">
    <div class="container">
      <div class="navbar-header">
        <button id="menu_slide" data-target="#navigation" aria-expanded="false" data-toggle="collapse" class="navbar-toggle collapsed" type="button">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
      </div>
      <div class="header_wrap">
        <div class="user_login">
          <ul>
            <li class="dropdown">
              <a href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-user-circle" aria-hidden="true"></i>
                <?php echo $loggedInEmail !== '' ? e($loggedInName ?: 'My Account') : 'Account'; ?>
                <i class="fa fa-angle-down" aria-hidden="true"></i>
              </a>
              <ul class="dropdown-menu">
                <?php if ($loggedInEmail !== '') { ?>
                  <li><a href="profile.php">Profile &amp; KYC Settings</a></li>
                  <li><a href="my-booking.php">My Bookings &amp; Invoices</a></li>
                  <li><a href="update-password.php">Update Password</a></li>
                  <li><a href="post-testimonial.php">Post a Testimonial</a></li>
                  <li><a href="my-testimonials.php">My Testimonials</a></li>
                  <li><a href="logout.php">Sign Out</a></li>
                <?php } else { ?>
                  <li><a href="#loginform" data-toggle="modal" data-dismiss="modal">Sign In</a></li>
                  <li><a href="#signupform" data-toggle="modal" data-dismiss="modal">Create Account</a></li>
                  <li><a href="admin/">Admin Console</a></li>
                <?php } ?>
              </ul>
            </li>
          </ul>
        </div>
        <div class="header_search">
          <div id="search_toggle" title="Search Cars"><i class="fa fa-search" aria-hidden="true"></i></div>
          <form action="search-carresult.php" method="get" id="header-search-form">
            <input type="text" name="q" value="<?php echo isset($_GET['q']) ? e($_GET['q']) : ''; ?>" placeholder="Search Swift, Thar, Creta, City..." class="form-control">
            <button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
          </form>
        </div>
      </div>
      <div class="collapse navbar-collapse" id="navigation">
        <ul class="nav navbar-nav">
          <li class="<?php echo $currentScript === 'index.php' ? 'active' : ''; ?>"><a href="index.php">Home</a></li>
          <li class="<?php echo ($currentScript === 'car-listing.php' || $currentScript === 'search-carresult.php') ? 'active' : ''; ?>"><a href="car-listing.php">Our Fleet</a></li>
          <li class="<?php echo ($currentScript === 'page.php' && $currentPageType === 'aboutus') ? 'active' : ''; ?>"><a href="page.php?type=aboutus">About Us</a></li>
          <li class="<?php echo ($currentScript === 'page.php' && $currentPageType === 'faqs') ? 'active' : ''; ?>"><a href="page.php?type=faqs">FAQs</a></li>
          <li class="<?php echo $currentScript === 'contact-us.php' ? 'active' : ''; ?>"><a href="contact-us.php">Contact Us</a></li>
          <?php if ($loggedInEmail !== '') { ?>
            <li class="<?php echo $currentScript === 'my-booking.php' ? 'active' : ''; ?>"><a href="my-booking.php">My Bookings</a></li>
          <?php } ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
