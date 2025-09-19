<?php
session_start();
include("../includes/head.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include your database connection

    // Get form data
    $name = isset($_POST["menuName"]) ? mysqli_real_escape_string($conn, $_POST["menuName"]) : "";


    // Prepare and bind the SQL statement with parameters
    $sql = "INSERT INTO menus (name) VALUES (?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        // Bind parameters to the statement
        mysqli_stmt_bind_param($stmt, "s", $name);

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            // Success message for the user
            $_SESSION['message'] = "Menu added successfully!";
          echo "<script>
    window.location.href = 'menus/all_menus';
</script>";
            exit();
        } else {
            // Error message for the user
            $error = "Error: " . mysqli_error($conn);
            echo "<div class='alert alert-danger' role='alert'>$error</div>";
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    } else {
        // Error message for the user
        $error = "Error: " . mysqli_error($conn);
        echo "<div class='alert alert-danger' role='alert'>$error</div>";
    }

    // Close the database connection
    mysqli_close($conn);
}

?>
