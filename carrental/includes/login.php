<?php
if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $plainPassword = $_POST['password'] ?? '';

    $sql = "SELECT id, EmailId, Password, FullName FROM tblusers WHERE EmailId = :email LIMIT 1";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();
    $user = $query->fetch(PDO::FETCH_OBJ);

    if ($user && verifyPasswordAndUpgrade($dbh, 'tblusers', 'id', $user->id, $plainPassword, $user->Password)) {
        session_regenerate_id(true);
        $_SESSION['login'] = $user->EmailId;
        $_SESSION['fname'] = $user->FullName;
        $currentpage = $_SERVER['REQUEST_URI'];
        echo "<script type='text/javascript'> document.location = " . json_encode($currentpage) . "; </script>";
    } else {
        echo "<script>alert('Invalid email or password. Please try again.');</script>";
    }
}
?>
<div class="modal fade" id="loginform">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h3 class="modal-title">Sign In to Ryde India</h3>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="login_wrap">
            <div class="col-md-12">
              <form method="post">
                <div class="form-group">
                  <label>Email Address</label>
                  <input type="email" class="form-control" name="email" placeholder="e.g. aarav@example.in" required>
                </div>
                <div class="form-group">
                  <label>Password</label>
                  <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                </div>
                <div class="form-group">
                  <input type="submit" name="login" value="Sign In" class="btn btn-block">
                </div>
              </form>
              <p style="font-size:12px; color:#64748b; margin-top:10px; margin-bottom:0;">
                Demo Customer: <code>test@gmail.com</code> / <code>Test@12345</code>
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer text-center">
        <p>New to Ryde India? <a href="#signupform" data-toggle="modal" data-dismiss="modal">Create Account</a></p>
        <p><a href="#forgotpassword" data-toggle="modal" data-dismiss="modal">Forgot Password?</a></p>
      </div>
    </div>
  </div>
</div>
