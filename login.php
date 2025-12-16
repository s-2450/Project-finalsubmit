<?php
// Checks if the session has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check for flash messages and clear them after use
$loginStatus = null;
if (isset($_SESSION['Flash_message'])) {
    $loginStatus = $_SESSION['Flash_message'];
    unset($_SESSION['Flash_message']);
}

$pageTitle = "Group 3 Project";
// Include the header file
include 'header.php';
?>

<!-- Banner -->
<img src="./img/banner/Membership-banner.png" class="img-fluid" alt="Membership Banner" />

<div class="container">
  <div class="row">
    <div class="mb-4"></div>

    <div class="col-md-1"></div>

    <div class="col-md-10">
      <h1>
        <p class="text-center">Member Login</p>
      </h1>
      
      <?php if ($loginStatus): ?>
          <div class="alert alert-<?php echo $loginStatus['type']; ?> text-center" role="alert">
              <?php echo $loginStatus['message']; ?>
          </div>
      <?php endif; ?>

      <!-- Login area -->
      <form action="login_handler.php" id="loginForm" method="POST" novalidate>
        <div class="mb-3">
          <label for="loginEmail" class="form-label">Email Address</label>
          <input type="email" class="form-control" name="email" id="loginEmail" required />
          <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>

        <div class="mb-3">
          <label for="loginPassword" class="form-label">Password</label>
          <input type="password" class="form-control" name="password" id="loginPassword" required />
          <div class="invalid-feedback">Password is required.</div>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>

        <br /><br />

        <a href="signup.php">Not Yet Registered?</a>
        <br />
        <a href="forgetpassword.php">Forgot password?</a>
      </form>
    </div>

    <div class="col-md-1"></div>
  </div>
</div>

<script src="/js/validation.js"></script>

<?php
// Include the footer file
include 'footer.php';
?>