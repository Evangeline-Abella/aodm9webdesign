<?php
session_start();
// Burahin ang lahat ng active session variable values
$_SESSION = array();

// Sirain ang buong temporary server session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// I-redirect pabalik sa landing home page o login page
header("Location: index.php");
exit();
?>