<?php
include("includes/config.php");

// Check if searchText is set and not empty
if (isset($_POST['searchText']) && !empty($_POST['searchText'])) {
    $search_keyword = isset($_POST['searchText']) ? mysqli_real_escape_string($conn, $_POST['searchText']) : "";


   
    $query = "SELECT 
                menus.name AS parent_menu_name,
                update_logs.id,
                update_logs.label,
                update_logs.description,
                update_logs.notification,
                update_logs.last_updated AS log_date
              FROM 
                update_logs
              JOIN 
                menus ON update_logs.parent_menu = menus.menu_id
              WHERE 
                update_logs.label LIKE ?
                OR update_logs.description LIKE ?
                OR update_logs.notification LIKE ?
                OR menus.name LIKE ?";

  
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
       
        $search_param = "%$search_keyword%";
        mysqli_stmt_bind_param($stmt, "ssss", $search_param, $search_param, $search_param, $search_param);

    
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);

            if ($result) {
                if (mysqli_num_rows($result) > 0) {
                    echo '<div style="z-index:9999;" class="table-responsive w-100 position-absolute">';
                    echo '<table class="table table-striped table-hover">';
                    echo '<thead class="thead-dark">';
                    echo '<tr>
                            <th class="text-nowrap">Parent Menu</th>
                            <th class="text-nowrap">Label</th>
                            <th colspan="2">Objective</th>
                            <th>Date</th>
                          </tr>';
                    echo '</thead>';
                    echo '<tbody>';

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $row['parent_menu_name'] . '</td>';
                        echo '<td>' . $row['label'] . '</td>';
                        echo "<td style='border-right:none !important;'>" . $row['notification'] . "</td>";
                        echo "<td style='border-left:none !important; text-align: center;'> 
                                <a class='fw-bold text-nowrap' href='notification_details?id={$row['id']}' style='text-decoration: none;'>View Details</a>
                              </td>";
                      
                        $dateTime = new DateTime($row["log_date"]);
                        $formattedDate = $dateTime->format("d M Y");
                        echo "<td class='text-nowrap'>" . $formattedDate . "</td>";

                    
                        if (isset($_SESSION['admin'])) {
                            echo "<td></td>";
                        }
                        echo '</tr>';
                    }

                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                } else {
                    echo '<div class="alert alert-warning" role="alert">No results found</div>';
                }
            } else {
                // Print MySQL error message if there's any
                echo '<div class="alert alert-danger" role="alert">Error: ' . mysqli_error($conn) . '</div>';
            }

  
            mysqli_stmt_close($stmt);
        }
    } else {
        
        $error = "Error: " . mysqli_error($conn);
        echo "<div class='alert alert-danger' role='alert'>$error</div>";
    }

    // Close the database connection
    mysqli_close($conn);
} else {
 
    echo "Please provide a search query.";
}

?>
