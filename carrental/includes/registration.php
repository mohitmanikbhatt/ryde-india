<?php
if (isset($_POST['signup'])) {
    $fname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['emailid'] ?? '');
    $mobile = trim($_POST['mobileno'] ?? '');
    $rawPassword = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmpassword'] ?? '';

    if ($fname === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please provide a valid full name and email address.');</script>";
    } elseif ($rawPassword !== $confirmPassword || strlen($rawPassword) < 6) {
        echo "<script>alert('Passwords must match and be at least 6 characters.');</script>";
    } else {
        $chk = $dbh->prepare("SELECT id FROM tblusers WHERE EmailId = :email LIMIT 1");
        $chk->execute(array(':email' => $email));
        if ($chk->rowCount() > 0) {
            echo "<script>alert('An account with this email already exists. Please sign in.');</script>";
        } else {
            $passwordHash = password_hash($rawPassword, PASSWORD_DEFAULT);
            $sql = "INSERT INTO tblusers(FullName, EmailId, ContactNo, Password, Country) VALUES(:fname, :email, :mobile, :password, 'India')";
            $query = $dbh->prepare($sql);
            $query->bindParam(':fname', $fname, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
            $query->bindParam(':password', $passwordHash, PDO::PARAM_STR);
            $query->execute();
            $lastInsertId = $dbh->lastInsertId();
            if ($lastInsertId) {
                echo "<script>alert('Registration successful! You can now sign in and book any car.');</script>";
            } else {
                echo "<script>alert('Something went wrong. Please try again.');</script>";
            }
        }
    }
}
?>
<script>
function checkAvailability() {
  jQuery.ajax({
    url: "check_availability.php",
    data: 'emailid=' + encodeURIComponent($("#emailid").val()),
    type: "POST",
    success: function(data) {
      $("#user-availability-status").html(data);
    }
  });
}
function validSignup() {
  if (document.signup.password.value !== document.signup.confirmpassword.value) {
    alert("Password and Confirm Password do not match.");
    document.signup.confirmpassword.focus();
    return false;
  }
  return true;
}
</script>
<div class="modal fade" id="signupform">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h3 class="modal-title">Create Your Ryde Account</h3>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="signup_wrap">
            <div class="col-md-12">
              <form method="post" name="signup" onSubmit="return validSignup();">
                <div class="form-group">
                  <input type="text" class="form-control" name="fullname" placeholder="Full Name (as on Driving License)" required>
                </div>
                <div class="form-group">
                  <input type="text" class="form-control" name="mobileno" placeholder="10-Digit Mobile Number" pattern="[0-9]{10}" maxlength="10" required>
                </div>
                <div class="form-group">
                  <input type="email" class="form-control" name="emailid" id="emailid" onBlur="checkAvailability()" placeholder="Email Address" required>
                  <span id="user-availability-status" style="font-size:12px;"></span>
                </div>
                <div class="form-group">
                  <input type="password" class="form-control" name="password" placeholder="Password (min 6 characters)" minlength="6" required>
                </div>
                <div class="form-group">
                  <input type="password" class="form-control" name="confirmpassword" placeholder="Confirm Password" minlength="6" required>
                </div>
                <div class="form-group checkbox">
                  <input type="checkbox" id="terms_agree" required checked>
                  <label for="terms_agree">I agree to the <a href="page.php?type=terms">Terms &amp; Conditions</a></label>
                </div>
                <div class="form-group">
                  <input type="submit" value="Create Account" name="signup" id="submit" class="btn btn-block">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer text-center">
        <p>Already have an account? <a href="#loginform" data-toggle="modal" data-dismiss="modal">Sign In Here</a></p>
      </div>
    </div>
  </div>
</div>
