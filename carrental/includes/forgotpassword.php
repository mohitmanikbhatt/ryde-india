<?php
if (isset($_POST['update'])) {
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $rawNew = $_POST['newpassword'] ?? '';
    $rawConf = $_POST['confirmpassword'] ?? '';

    if ($rawNew !== $rawConf || strlen($rawNew) < 6) {
        echo "<script>alert('Passwords must match and be at least 6 characters.');</script>";
    } else {
        $sql = "SELECT id FROM tblusers WHERE EmailId = :email AND ContactNo = :mobile LIMIT 1";
        $query = $dbh->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $query->execute();
        if ($query->rowCount() > 0) {
            $newHash = password_hash($rawNew, PASSWORD_DEFAULT);
            $con = "UPDATE tblusers SET Password = :newpassword WHERE EmailId = :email AND ContactNo = :mobile";
            $chngpwd1 = $dbh->prepare($con);
            $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
            $chngpwd1->bindParam(':mobile', $mobile, PDO::PARAM_STR);
            $chngpwd1->bindParam(':newpassword', $newHash, PDO::PARAM_STR);
            $chngpwd1->execute();
            echo "<script>alert('Your password has been reset successfully. You can now sign in.');</script>";
        } else {
            echo "<script>alert('Email address or registered mobile number did not match.');</script>";
        }
    }
}
?>
<script type="text/javascript">
function validForgot() {
  if (document.chngpwd.newpassword.value !== document.chngpwd.confirmpassword.value) {
    alert("New Password and Confirm Password do not match.");
    document.chngpwd.confirmpassword.focus();
    return false;
  }
  return true;
}
</script>
<div class="modal fade" id="forgotpassword">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h3 class="modal-title">Reset Password</h3>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="forgotpassword_wrap">
            <div class="col-md-12">
              <form name="chngpwd" method="post" onSubmit="return validForgot();">
                <div class="form-group">
                  <input type="email" name="email" class="form-control" placeholder="Registered Email Address*" required>
                </div>
                <div class="form-group">
                  <input type="text" name="mobile" class="form-control" placeholder="Registered 10-Digit Mobile*" required>
                </div>
                <div class="form-group">
                  <input type="password" name="newpassword" class="form-control" placeholder="New Password (min 6 chars)*" minlength="6" required>
                </div>
                <div class="form-group">
                  <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password*" minlength="6" required>
                </div>
                <div class="form-group">
                  <input type="submit" value="Reset My Password" name="update" class="btn btn-block">
                </div>
              </form>
              <div class="text-center">
                <p><a href="#loginform" data-toggle="modal" data-dismiss="modal"><i class="fa fa-angle-double-left" aria-hidden="true"></i> Back to Sign In</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
