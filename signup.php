<?php
// Checks if the session has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$xmlFile = './XML/userDetail.xml';

// Server-Side Data Processing & XML Writing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and Sanitize input data
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $gender = $_POST['gender'] ?? 'Rather not say';
    $dobDay = $_POST['dob_day'] ?? '';
    $dobMonth = $_POST['dob_month'] ?? '';
    $dobYear = $_POST['dob_year'] ?? '';
    
    // Handle Checkbox (If checked, value is '1', otherwise it doesn't exist)
    $termsAccepted = isset($_POST['terms_accepted']) ? 'true' : 'false';
    $receivePromo = isset($_POST['receive_promo']) ? 'true' : 'false';

    // Simple Server-Side Validation (basic checks before saving anything)
    $hasError = false;
    $errorMessage = '';
    
    if (empty($username) || empty($email) || empty($password) || empty($firstName) || empty($lastName) || $termsAccepted === 'false') {
        // Error: Mandatory fields missing
        $errorMessage = 'Registration failed: Please fill in all required fields.';
        $hasError = true;
    } else if ($password !== $password_confirm) {
        // Error: Passwords don't match
        $errorMessage = 'Registration failed: The entered passwords do not match.';
        $hasError = true;
    } 
    // Password Complexity Check (at least 8 characters, must include one letter and one number)
    else if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
        // Error: Password too weak
        $errorMessage = 'Registration failed: Password must be at least 8 characters long and include one letter and one number.';
        $hasError = true;
    } 
    // Check if a birthday month was selected (preventing the default 'Month' value)
    else if ($dobMonth === 'Month') {
          // Error: Month wasn't selected properly
          $errorMessage = 'Registration failed: Please select a valid month.';
          $hasError = true;
    }
    
    if ($hasError) {
        // If there's an error, set a flash message for the user
        $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => $errorMessage];
    } else {
        // Prepare data for storage
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $dob = "{$dobYear}-{$dobMonth}-{$dobDay}"; // Format as YYYY-MM-DD
        
        try {
            // Load or initialize the XML file
            if (!file_exists($xmlFile) || filesize($xmlFile) === 0) {
                 $xmlString = '<?xml version="1.0" encoding="UTF-8"?><UserAccounts></UserAccounts>';
                 $xml = simplexml_load_string($xmlString);
            } else {
                 // File exists, just load it
                 $xml = simplexml_load_file($xmlFile);
            }
            
            if ($xml === false) {
                 // XML parsing failed
                 throw new Exception("Unable to load or parse the XML file.");
            }
            
            // Determine the next User ID and check for duplicate Email
            $nextId = 1;
            $emailExists = false;
            foreach ($xml->User as $user) {
                // Calculate the next available ID
                $currentId = (int)$user['id'];
                if ($currentId >= $nextId) {
                    $nextId = $currentId + 1;
                }
                // Check if the Email is already registered
                if (strtolower((string)$user->Email) === strtolower($email)) {
                    $emailExists = true;
                    break;
                }
            }
            
            if ($emailExists) {
                 // Error: Email already in use
                 $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'Registration failed: This email address is already registered.'];
            } else {
            
                // Create a new <User> node and assign values
                $newUser = $xml->addChild('User');
                $newUser->addAttribute('id', $nextId);
                
                $newUser->addChild('Username', $username);
                $newUser->addChild('Email', $email);
                $newUser->addChild('Password', $hashedPassword); 
                $newUser->addChild('FirstName', $firstName);
                $newUser->addChild('LastName', $lastName);
                $newUser->addChild('Gender', $gender);
                $newUser->addChild('DOB', $dob);
                $newUser->addChild('AcceptedTerms', $termsAccepted);
                $newUser->addChild('ReceivePromo', $receivePromo);
                
                // Write the updated XML back to the file
                $dom = new DOMDocument("1.0");
                $dom->preserveWhiteSpace = false;
                $dom->formatOutput = true;
                $dom->loadXML($xml->asXML()); 
                
                if ($dom->save($xmlFile) !== false) {
                    // Success, Show a happy message
                    $_SESSION['Flash_message'] = ['type' => 'success', 'message' => 'Congratulations! Your account has been successfully registered. You can now log in.'];
                    
                    // Successful registration, redirect to the login page
                    header('Location: login.php');
                    exit;
                } else {
                    // Error: Failed to write file
                    throw new Exception("Unable to write to the XML file, please check file permissions.");
                }
            }
            
        } catch (Exception $e) {
            // Log the error for debugging
            error_log("XML Write Error: " . $e->getMessage());
            // Show a generic error to the user
            $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'Server Error: Unable to complete registration.'];
        }
    }
    
    // If there was an error, redirect back to signup.php to display the message
    if (isset($_SESSION['Flash_message']) && $_SESSION['Flash_message']['type'] === 'danger') {
        header('Location: signup.php');
        exit;
    }
}

// HTML Structure and Display
$pageTitle = "Group 3 Project";
// Include the header file
include 'header.php';
?>

<!-- Banner -->
<img src="./img/banner/Membership-banner.png" class="img-fluid" alt="Membership Banner">

<div class="container">
  <div class="row">
    <div class="mb-4"></div>
    <div class="col-md-1"></div>
    <div class="col-md-10">

      <h1 class="text-center">New Member Registration</h1>

      <!-- Registration form -->
      <form action="signup.php" method="POST" novalidate> 

        <div class="mb-3">
          <label for="exampleInputUsername1" class="form-label">Username</label>
          <input type="text" class="form-control" id="exampleInputUsername1"
            placeholder="Please Enter Your Username Here" name="username" required>
            <div class="invalid-feedback">Username is required.</div>
        </div>

        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">Email Address</label>
          <input type="email" class="form-control" id="exampleInputEmail1"
            placeholder="Please Enter Your Email Address Here" name="email" required>
            <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>

        <div class="row">
          <div class="col">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" id="exampleInputPassword1"
              placeholder="Enter password (min 8 chars, incl. number & letter)" name="password" required>
            <div class="invalid-feedback">Password must meet complexity requirements (8 characters, containing a number and a letter).</div>
            
            <div class="mt-2" id="password-reqs-signup" style="display: none;">
                <small class="form-text text-muted">Password must contain:</small>
                <ul class="list-unstyled">
                    <li id="lengthReqSignup" class="text-danger"><i class="bi bi-x-circle-fill"></i> Minimum 8 characters</li>
                    <li id="letterReqSignup" class="text-danger"><i class="bi bi-x-circle-fill"></i> A letter (A-Z or a-z)</li>
                    <li id="numberReqSignup" class="text-danger"><i class="bi bi-x-circle-fill"></i> A number (0-9)</li>
                </ul>
            </div>
          </div> 
          <div class="col">
            <label for="exampleInputPassword2" class="form-label">Password Confirmation</label>
            <input type="password" class="form-control" id="exampleInputPassword2"
              placeholder="Re-enter your password" name="password_confirm" required>
            <div class="invalid-feedback">The two passwords do not match.</div>
          </div>
        </div>
        <br>

        <div class="row">
          <div class="col">
            <label for="firstName" class="form-label">First Name</label>
            <input type="text" class="form-control" id="firstName" placeholder="Please Enter Your First Name Here" name="first_name" required>
            <div class="invalid-feedback">First Name is required.</div>
          </div>
          <div class="col">
            <label for="lastName" class="form-label">Last Name</label>
            <input type="text" class="form-control" id="lastName" placeholder="Please Enter Your Last Name Here" name="last_name" required>
            <div class="invalid-feedback">Last Name is required.</div>
          </div>
        </div>

        <br>
        
        <fieldset class="row mb-3">
          <legend class="col-form-label col-sm-2 pt-0">Gender</legend>
          <div class="col-sm-10">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="gridRadios1" value="Male" checked>
              <label class="form-check-label" for="gridRadios1">Male</label>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="gridRadios2" value="Female">
              <label class="form-check-label" for="gridRadios2">Female</label>
            </div>

            <div class="form-check">
              <input class="form-check-input" type="radio" name="gender" id="gridRadios3" value="Rather not say">
              <label class="form-check-label" for="gridRadios3">Rather not say</label>
            </div>
          </div>
        </fieldset>

        <div class="row">
          <p>Date of Birth</p>
          <div class="col">
            <input type="number" class="form-control" placeholder="Day" name="dob_day" min="1" max="31" required>
            <div class="invalid-feedback">Day is required.</div>
          </div>
          <div class="col">
            <select class="form-select" name="dob_month" required>
              <option value="Month">Month</option>
              <option value="01">1</option>
              <option value="02">2</option>
              <option value="03">3</option>
              <option value="04">4</option>
              <option value="05">5</option>
              <option value="06">6</option>
              <option value="07">7</option>
              <option value="08">8</option>
              <option value="09">9</option>
              <option value="10">10</option>
              <option value="11">11</option>
              <option value="12">12</option>
            </select>
            <div class="invalid-feedback">Month is required.</div>
          </div>
          <div class="col">
            <input type="number" class="form-control" placeholder="Year" name="dob_year" min="1900" max="<?php echo date('Y'); ?>" required>
            <div class="invalid-feedback">Year is required.</div>
          </div>
        </div>

        <br>

        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="termsCheckbox" name="terms_accepted" value="1" required>
          <label class="form-check-label" for="termsCheckbox">
            I have read and accept the above Terms and Conditions (including the terms in the Disclaimer).
          </label>
          <div class="invalid-feedback">You must accept the terms.</div>
        </div>

        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="promoCheckbox" name="receive_promo" value="1">
          <label class="form-check-label" for="promoCheckbox">
            I agree to receive promotional information from BBBOX.
          </label>
        </div>

        <div class="col-auto">
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
      
    </div>
    <div class="col-md-1"></div>
  </div>
</div>

<script src="/js/signup_validation.js"></script>

<?php
// Include the footer file
include 'footer.php';
?>