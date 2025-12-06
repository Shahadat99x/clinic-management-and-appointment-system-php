<?php
// Start session if not already started
if (!isset($_SESSION)) session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page with optional success message
header("Location: /app/login.php?logged_out=true");
exit;
