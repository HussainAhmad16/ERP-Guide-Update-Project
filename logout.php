<?php
// Start the session
session_start();

// Destroy all session data
session_destroy();

// Unset all session variables
session_unset();

echo "<script> window.location.href = 'index';  </script>"
?>

   
     
