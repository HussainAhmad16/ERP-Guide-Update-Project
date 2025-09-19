<?php
session_start();
include("../includes/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if(isset($_POST['menu_id']) && !empty($_POST['menu_id'])) {
        // Sanitize the input to prevent SQL injection
        $menuId = mysqli_real_escape_string($conn, $_POST['menu_id']);

        // Disable foreign key checks
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

        // Construct the SQL query to delete the menu item
        $query = "DELETE FROM menus WHERE menu_id = '$menuId'";

        // Execute the deletion query
        if (mysqli_query($conn, $query)) {
            // Deletion successful
            echo "success";
        } else {
            // Deletion failed
            echo "error";
        }

        // Enable foreign key checks
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    } else {
        // Invalid menu ID
        echo "error";
    }
} else {
    // Invalid request method
    echo "error";
}

// Close the database connection
mysqli_close($conn);
?>
