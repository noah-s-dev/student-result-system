<?php
/**
 * Student Logout
 * Student Result Management System
 */

require_once '../includes/auth.php';

// Logout user
$result = $auth->logout();

// Redirect to login page with success message
header('Location: ../index.php?success=logout');
exit();
?>

