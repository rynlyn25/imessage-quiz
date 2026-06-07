<?php
session_start();
session_unset();    // Clear all session memory
session_destroy();  // Destroy the session entirely
header("Location: login.php"); // Send them back to the login screen
exit();
?>