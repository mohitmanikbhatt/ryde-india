<?php
session_start();
error_reporting(0);
include('includes/config.php');

$pagetype = trim($_GET['type'] ?? 'aboutus');
$sql = "SELECT type, detail, PageName FROM tblpages WHERE type = :pagetype LIMIT 1";
$query = $dbh->prepare($sql);
$query->bindParam(':pagetype', $pagetype, PDO::PARAM_STR);
$query->execute();
$pageObj = $query->fetch(PDO::FETCH_OBJ);

if (!$pageObj && $pagetype === 'license') {
    $pageObj = (object) array(
        'type' => 'license',
        'PageName' => 'MIT Software License',
        'detail' => '<div class="ryde-legal-doc"><h4>MIT License</h4><p><strong>Copyright &copy; ' . date('Y') . ' Mohit Manik Bhatt</strong></p><p>Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the &ldquo;Software&rdquo;), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:</p><p>The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.</p><p>THE SOFTWARE IS PROVIDED &ldquo;AS IS&rdquo;, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.</p></div>',
    );
}

$pageTitle = ($pageObj ? $pageObj->PageName : 'Information') . ' | Ryde India';
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<?php include('includes/head.php'); ?>
</head>
<body>
<?php include('includes/colorswitcher.php'); ?>
<?php include('includes/header.php'); ?>

<section class="page-header aboutus_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1><?php echo e($pageObj ? $pageObj->PageName : 'Information'); ?></h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li><?php echo e($pageObj ? $pageObj->PageName : 'Page'); ?></li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>

<section class="about_us section-padding">
  <div class="container">
    <div class="section-header text-center">
      <h2><?php echo e($pageObj ? $pageObj->PageName : 'Page Not Found'); ?></h2>
    </div>
    <?php if ($pageObj) { ?>
      <div><?php echo $pageObj->detail; ?></div>
    <?php } else { ?>
      <div class="ryde-legal-doc text-center"><p>Requested page was not found.</p></div>
    <?php } ?>
  </div>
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
</body>
</html>
