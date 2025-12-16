<?php
// Checks if the session has not been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set Flash Message
$_SESSION['Flash_message'] = ['type' => 'success', 'message' => 'You have been successfully logged out.'];

// Clear all data stored in the current session
$_SESSION = array();

// Delete the Session Cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the Session on the Server
session_destroy();

// Send the user back to the main page
header('Location: index.php');
exit;
?>