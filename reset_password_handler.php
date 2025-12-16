<?php
// Checks if the session has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set XML file path
$xmlFile = './XML/userDetail.xml'; 

// Check request method (Only POST requests allowed, obviously)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'Invalid request method. Go back and try again!'];
    header('Location: forgetpassword.php');
    exit;
}

// Get and sanitize form data (Pulling the inputs from the form)
$email = trim($_POST['email'] ?? '');
$oldPassword = $_POST['old_password'] ?? '';
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

// Perform Server-Side Validation
$errors = [];
if (empty($email) || empty($oldPassword) || empty($newPassword) || empty($confirmPassword)) {
    $errors[] = 'Oops! All fields are required.';
}
if ($newPassword !== $confirmPassword) {
    $errors[] = 'The new password and confirmation password do not match. Check your typing!';
}

// Requirement: Min 8 chars, must include one letter (A-Z or a-z) AND one number (0-9)
if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $newPassword)) {
    $errors[] = 'Your new password needs to be at least 8 characters long, and must include both a letter and a number.';
}


if (!empty($errors)) {
    // Collect all errors into one flash message (looks cleaner)
    $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => implode(' ', $errors)];
    header('Location: forgetpassword.php');
    exit;
}


// Load XML Data and Find User
$userFound = false;
$passwordUpdated = false;

if (file_exists($xmlFile)) {
    try {
        // Try to load XML
        libxml_use_internal_errors(true); 
        $xml = simplexml_load_file($xmlFile);
        
        if ($xml === false) {
            libxml_clear_errors();
            // Logging the specific error for debugging later
            throw new Exception("XML_LOAD_FAIL"); 
        }

        // Iterate through users and find the Email
        foreach ($xml->User as $user) {
            $userEmail = trim((string)$user->Email);
            $storedHash = (string)$user->Password;

            if (strtolower($userEmail) === strtolower($email)) {
                $userFound = true;
                
                // Verify old password
                if (password_verify($oldPassword, $storedHash)) {
                    
                    // Verification success
                    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    $user->Password = $newHash;
                    
                    // XML Write Section
                    
                    // Use DOMDocument for pretty formatting
                    $dom = new DOMDocument("1.0", "UTF-8");
                    $dom->preserveWhiteSpace = false;
                    $dom->formatOutput = true;
                    
                    if (!$dom->loadXML($xml->asXML())) {
                         throw new Exception("XML_DOM_CONVERT_FAIL");
                    }
                    
                    $formattedXmlString = $dom->saveXML();

                    // Write to file using file_put_contents
                    $success = file_put_contents($xmlFile, $formattedXmlString);

                    if ($success === false) {
                        // File write failed
                        throw new Exception("FILE_WRITE_FAIL"); 
                    } else {
                        // Stop the loop
                        $passwordUpdated = true;
                        break; 
                    }
                    
                } else {
                    // Old password incorrect
                    $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'The old password you entered is incorrect. Did you type it right?'];
                    header('Location: forgetpassword.php');
                    exit;
                }
            }
        }

    } catch (Exception $e) {
        // Catch all internal errors and provide a helpful message
        $message = "Server internal error. Please try again later (or tell the dev team).";
        
        if ($e->getMessage() === "FILE_WRITE_FAIL") {
             $message = 'Password update failed: Cannot write to XML file. **You might need to run `chmod 777 XML/userDetail.xml` in the terminal again.**';
        } elseif ($e->getMessage() === "XML_LOAD_FAIL") {
             $message = 'XML database loading failed. Check the XML file format, seriously.';
        }
        
        error_log("Password Reset Error: " . $e->getMessage());
        $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => $message];
        header('Location: forgetpassword.php');
        exit;
    }
} else {
    // XML file path is wrong
    $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'XML database file not found (' . $xmlFile . '). Maybe the path is wrong?'];
    header('Location: forgetpassword.php');
    exit;
}

// Handle Final Result
if ($passwordUpdated) {
    // Redirect to login page
    $_SESSION['Flash_message'] = ['type' => 'success', 'message' => 'Password successfully updated! Go log in with your super secure new password.'];
    header('Location: login.php'); 
    exit;
} else {
    // If the loop finished but the password wasn't updated, the email wasn't found
    $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'User account with this email address was not found. Are you sure you registered?'];
    header('Location: forgetpassword.php');
    exit;
}
?>