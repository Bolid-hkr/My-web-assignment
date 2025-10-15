  <?php
session_start();        
session_unset();        // Clearing all session variables
session_destroy();      

// Redirecting to login page
header("Location: login.php");
exit();
?>
