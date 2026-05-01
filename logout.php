<?php
/**
 * Vrikaya Luxury Interiors - Secure Logout
 * This file clears all active sessions and redirects to the login portal.
 */

// 1. Initialize the session
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// 2. Unset all session variables
$_SESSION = array();

// 3. Destroy the session cookie if it exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Finally, destroy the session
session_destroy();

// 5. Redirect to the login page with a logged-out status
header("Location: login?status=loggedout");
exit();
?>