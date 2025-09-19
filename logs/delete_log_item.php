<?php

if (isset($_GET['id'])) {
    // Include your database connection file
    include_once "../includes/config.php";

    // Sanitize the ID parameter to prevent SQL injection
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Disable foreign key checks
    mysqli_query($conn, 'SET foreign_key_checks = 0');

    // Get the record from update_logs
    $selectQuery = "SELECT * FROM update_logs WHERE id = $id";
    $result = mysqli_query($conn, $selectQuery);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        // Insert the record into archive_logs
        $insertQuery = "INSERT INTO archive_logs (parent_menu, label, description, notification, type, last_updated) 
                        VALUES ('" . $row['parent_menu'] . "', '" . $row['label'] . "', '" . $row['description'] . "', '" . $row['notification'] . "', '" . $row['type'] . "', '" . $row['last_updated'] . "')";
        mysqli_query($conn, $insertQuery);

        // Delete the record from update_logs
        $deleteQuery = "DELETE FROM update_logs WHERE id = $id";
        if (mysqli_query($conn, $deleteQuery)) {
            // Item moved to archive_logs and deleted successfully
            echo "success";
        } else {
            // Failed to delete the item
            echo "failed";
        }
    } else {
        // Error fetching record from update_logs
        echo "failed";
    }

    // Enable foreign key checks
    mysqli_query($conn, 'SET foreign_key_checks = 1');

    // Close the database connection
    mysqli_close($conn);
} else {
    // Invalid request, no ID provided
    echo "failed";
}
?>
