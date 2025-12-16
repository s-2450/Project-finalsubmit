<?php
// Checks if the session has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = "Group 3 Project";
// Include the header file
include 'header.php'; 

// Retrieve the login status and user details from the session
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
// Retrieve session variables safely, using htmlspecialchars for output protection
$sessionEmail = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; 
$sessionUsername = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'N/A'; 

// This email is passed to JavaScript. It is set only if the user is logged in
$userEmail = $isLoggedIn ? $sessionEmail : ''; 

?>

 <img src="./img/banner/Contact-us-banner.png" class="img-fluid" alt="Contact Us Banner" />

<div class="container">
  <div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-10">
      
      <h1>
        <p class="text">Contact Us</p>
      </h1>

      <p class="text">
        Please feel free to contact us via the form below, or use our CS
        hotline (+852 2468 1357) during office hours if you need any
        assistance.
      </p>

      <p class="text">
        We typically respond within 1–2 business days. By submitting, you
        agree to be contacted regarding your enquiry.
      </p>
      <br />
      <div id="status-message" class="alert d-none" role="alert"></div>

      <form id="contactForm" novalidate>
        <div class="row">
          <div class="col">
            <label for="firstName" class="form-label">First Name</label>
            <input type="text" class="form-control" id="firstName" name="firstName"
              placeholder="Please Enter Your First Name Here" required />
            <div class="invalid-feedback">First Name is required.</div>
          </div>

          <div class="col">
            <label for="lastName" class="form-label">Last Name</label>
            <input type="text" class="form-control" id="lastName" name="lastName"
              placeholder="Please Enter Your Last Name Here" required />
            <div class="invalid-feedback">Last Name is required.</div>
          </div>
        </div>

        <br />

        <div class="mb-3">
          <label for="emailAddress" class="form-label">Email Address</label>
          <input type="email" class="form-control" id="emailAddress" name="emailAddress"
            placeholder="Please Enter Your Email Address Here (e.g., name@example.com)" 
            value="<?php echo $userEmail; ?>" required 
            <?php echo $isLoggedIn ? 'readonly' : '';  ?>
          />
          <div class="invalid-feedback">Email is required and must be a valid format.</div>
        </div>
        
        <div class="mb-3">
          <label for="emailSubject" class="form-label">Subject</label>
          <input type="text" class="form-control" id="emailSubject" name="emailSubject"
            placeholder="Please Enter the Subject Here" required />
          <div class="invalid-feedback">Subject is required.</div>
        </div>

        <div class="mb-3">
          <label for="emailMessage" class="form-label">Your Comments</label>
          <textarea class="form-control" id="emailMessage" name="emailMessage" rows="5" 
            placeholder="Please Enter Your Comments Here" required></textarea>
          <div class="invalid-feedback">Message content is required.</div>
        </div>

        <button type="submit" class="btn btn-primary">Send Message</button>
      </form>
      
      <?php if ($isLoggedIn): ?>
      <hr class="my-5">
      
      <h2 class="h4 mb-3">Sent Mail Inbox</h2>
      <p class="text-muted">Messages stored in your browser's local storage.</p>
      
      <div id="inboxList" class="list-group">
          <p class="text-center text-muted mt-3" id="inbox-empty-message">No messages sent yet.</p>
      </div>
      <button id="clearInboxBtn" class="btn btn-sm btn-outline-danger mt-3 d-none">Clear My Sent Mail</button>
      <?php endif; ?>

    </div>
    <div class="col-md-1"></div>
  </div>
</div>

<script>
    // Passes PHP's login state to the JavaScript file
    const IS_LOGGED_IN = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
    // Passes PHP's sanitized email to the JavaScript file (used for pre-fill and filtering inbox)
    const CURRENT_USER_EMAIL = '<?php echo $userEmail; ?>';    
</script>

<script src="./js/contactus.js"></script>

<?php
// Include the footer file
include 'footer.php';
?>