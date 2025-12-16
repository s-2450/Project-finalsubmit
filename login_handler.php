<?php
// Checks if the session has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check Request Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'Invalid request method.'];
    header('Location: login.php');
    exit;
}

// Retrieve and Sanitize Form Data
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Basic Field Validation
if (empty($email) || empty($password)) {
    $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'Email and password are required fields.'];
    header('Location: login.php');
    exit;
}

// XML Data Loading and Verification
$xmlFile = './XML/userDetail.xml';
$userFound = false;
$userData = null;

if (file_exists($xmlFile)) {
    try {
        $xml = simplexml_load_file($xmlFile);
        if ($xml === false) {
            throw new Exception("Failed to load or parse the XML file.");
        }

        // Iterate through all <User> elements
        foreach ($xml->User as $user) {
            // Get user's email and stored hash
            $userEmail = trim((string)$user->Email); 
            $storedPasswordHash = (string)$user->Password;

            // Check if the provided email matches a record (case-insensitive)
            if (strtolower($userEmail) === strtolower($email) && password_verify($password, $storedPasswordHash)) {
                
                // Match found and verified, Extract all necessary user data
                $userFound = true;
                $userData = [
                    'id' => (int)$user['id'], 
                    'username' => (string)$user->Username,
                    'email' => $userEmail,
                    'firstName' => (string)$user->FirstName,
                    'lastName' => (string)$user->LastName,
                ];
                // Credentials matched, stop the loop
                break;
            }
        }
    } catch (Exception $e) {
        // Log the error for internal review
        error_log("Login XML Error: " . $e->getMessage());
        $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'Internal server error, please try again later.'];
        header('Location: login.php');
        exit;
    }
}

// Handle Login Result and Redirection
if ($userFound) {
    // LOGIN SUCCESS: Set Session Variables
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['username'] = $userData['username'];
    $_SESSION['email'] = $userData['email']; 
    $_SESSION['firstName'] = $userData['firstName'];
    $_SESSION['lastName'] = $userData['lastName'];
    $_SESSION['logged_in'] = true;
    
    // Set success message and redirect to the homepage
    $_SESSION['Flash_message'] = ['type' => 'success', 'message' => 'Welcome Back，' . htmlspecialchars($userData['username']) . '！'];
    header("Location: index.php");
    exit;
} else {
    // Check if the Email exists to provide a slightly more specific message
    $emailExists = false;
    if (isset($xml)) { 
        foreach ($xml->User as $user) {
            $userEmail = trim((string)$user->Email);
            if (strtolower($userEmail) === strtolower($email)) {
                $emailExists = true;
                break;
            }
        }
    }
    
    if ($emailExists) {
        $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'Incorrect password.'];
    } else {
        $_SESSION['Flash_message'] = ['type' => 'danger', 'message' => 'Email address not found.'];
    }
    // Redirect back to the login page to show the error
    header('Location: login.php');
    exit;
}
?>