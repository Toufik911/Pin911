<?php
session_start();

// Remove all admin session data
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);

// Or destroy all sessions (optional)
// session_destroy();

// Redirect to admin login page
header("Location: admin_auth.php");
exit;
?>
