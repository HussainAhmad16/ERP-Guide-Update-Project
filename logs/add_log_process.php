<?php
session_start();
include("../includes/head.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $logLabel = isset($_POST["logLabel"]) ? mysqli_real_escape_string($conn, $_POST["logLabel"]) : "";
    $logDescription = isset($_POST["logDescription"]) ? mysqli_real_escape_string($conn, $_POST["logDescription"]) : "";
    $notification = isset($_POST["notification"]) ? mysqli_real_escape_string($conn, $_POST["notification"]) : "";
    $menuId = isset($_POST["menu_id"]) ? intval($_POST["menu_id"]) : 0; // Sanitize and validate integer input
    $logType = isset($_POST["logType"]) ? mysqli_real_escape_string($conn, $_POST["logType"]) : "";
    $lastUpdated = empty($_POST['logDate']) ? date('Y-m-d H:i:s') : $_POST['logDate'];
    $logDescription = nl2br($_POST['logDescription']);

    // Check if 'other' option is selected
    if ($logType === 'other') {
        // If 'other' is selected, get the value from the input field
        $otherLogType = isset($_POST["otherLogType"]) ? mysqli_real_escape_string($conn, $_POST["otherLogType"]) : "";
        $logType = $otherLogType; // Assign the value of otherLogType to logType
    }

    $sql = "INSERT INTO update_logs (label, description, last_updated, notification, parent_menu, type) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssss", $logLabel, $logDescription, $lastUpdated, $notification, $menuId, $logType);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = "Log added successfully!";
            echo "<script>
                        window.location.href = 'all_logs';
                  </script>";
        } else {
            $error = "Error: " . mysqli_error($conn);
            echo "<div class='alert alert-danger' role='alert'>$error</div>";
        }

        mysqli_stmt_close($stmt);
    } else {
        $error = "Error: " . mysqli_error($conn);
        echo "<div class='alert alert-danger' role='alert'>$error</div>";
    }

    mysqli_close($conn);
}
?>
