<?php
session_start();
include('includes/config.php');
error_reporting(0);
http_response_code(404);
$pageTitle = 'Page Not Found (404) | Ryde India';
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php include('includes/head.php'); ?>
</head>
<body>
<?php include('includes/header.php'); ?>

<section class="ryde-section-pad ryde-bg-light">
  <div class="container">
    <div class="ryde-legal-doc text-center" style="max-width:620px; margin:20px auto; padding:48px 32px;">
      <div style="font-size:64px; font-weight:800; color:#e11d48; line-height:1;">404</div>
      <h2 style="margin-top:12px; margin-bottom:10px;">Route Not Found</h2>
      <p style="color:#64748b; margin-bottom:26px;">
        Looks like you took a wrong turn. Let&rsquo;s get you back on the highway with our Indian fleet.
      </p>
      <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
        <a href="index.php" class="btn">Back to Home</a>
        <a href="car-listing.php" class="btn outline">Browse Indian Cars</a>
      </div>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
</body>
</html>
