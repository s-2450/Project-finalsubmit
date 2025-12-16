<?php
// Checks if the session has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Group 3 Project";
// Include the header file
include 'header.php';

// Check for Flash messages and clear them after use
$flashMessage = null;
if (isset($_SESSION['Flash_message'])) {
    $flashMessage = $_SESSION['Flash_message'];
    unset($_SESSION['Flash_message']);
}
?>

<!-- Banner -->
<img src="./img/banner/Membership-banner.png" class="img-fluid" alt="Membership Banner" />

<!-- Reset password area -->
<div class="container">
  <div class="row">
    <div class="mb-4"></div>

    <div class="col-md-1"></div>
    <div class="col-md-10">
      <h1>
        <p class="text-center">Reset Password</p>
      </h1>
      
      <?php if ($flashMessage): ?>
          <div class="alert alert-<?php echo $flashMessage['type']; ?> text-center" role="alert">
              <?php echo $flashMessage['message']; ?>
          </div>
      <?php endif; ?>

      <p>
        Please enter your email address and current password to verify your identity, then set your new password.
      </p>

      <form id="updatePasswordForm" action="reset_password_handler.php" method="POST" novalidate>
        
        <div class="mb-3">
          <label for="resetEmail" class="form-label">Email Address (Your Account)</label>
          <input type="email" class="form-control" id="resetEmail" name="email" 
            placeholder="Please Enter Your Email Address Here" required />
          <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>
        
        <div class="mb-3">
            <label for="oldPassword" class="form-label">Old Password</label>
            <input type="password" class="form-control" id="oldPassword" name="old_password" required />
            <div class="invalid-feedback">Your old password is required.</div>
        </div>
        
        <div class="mb-3">
            <label for="newPassword" class="form-label">New Password</label>
            <input type="password" class="form-control" id="newPassword" name="new_password" required />
            
            <div id="passwordFeedback" class="mt-2 small">
                <ul class="list-unstyled">
                    <li id="lengthReq" class="text-danger"><i class="bi bi-x-circle-fill"></i> Minimum 8 characters</li>
                    <li id="letterReq" class="text-danger"><i class="bi bi-x-circle-fill"></i> Must contain at least one letter (A-Z or a-z)</li>
                    <li id="numberReq" class="text-danger"><i class="bi bi-x-circle-fill"></i> Must contain at least one number (0-9)</li>
                    </ul>
            </div>
        </div>
          
        <div class="mb-3">
            <label for="confirmPassword" class="form-label">Confirm New Password</label>
            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required />
            <div id="confirmPasswordFeedback" class="invalid-feedback">The confirmation password must match the new password.</div>
        </div>

        <button type="submit" class="btn btn-primary">Update Password</button>
      </form>
      
      <p class="mt-3 text-center">
        <a href="login.php">Return to Login Page</a>
      </p>

    </div>
    <div class="col-md-1"></div>
  </div>
</div>
<?php
// Include the footer file
include 'footer.php';
?>