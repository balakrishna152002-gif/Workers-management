<?php
/**
 * Secure Session Termination Controller
 * File Path: logout.php
 * Purpose: Destroys active session models and prevents back-button exploits.
 */

session_start();

// 1. Clear all session array storage keys completely
$_SESSION = array();

// 2. If session initialization cookies exist, destroy them from the client browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Clear the background memory register space on the server
session_destroy();

// 4. Return the user safely back to the clean authentication landing interface
header("Location: index.php");
exit();
?>