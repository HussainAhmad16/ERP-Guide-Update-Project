<?php
session_start();
include("includes/head.php");
include("includes/nav.php");?>

<style>
  #notificationDiv {
    height: 100%;
    padding: 20px;
    /* background: #424769; */
    border-radius: 10px; 
    /* border: solid 5px; */
 
 margin-top: 0px !important;
  }
 
  #card-body{
    border-radius: 50px !important;
    
  }

</style>

<?php
// Retrieve the search term from the GET request
$id = $_GET['id'];

// Prepare the SQL statement with a placeholder for the parameter
$sql = "SELECT * FROM update_logs WHERE id = ?";
$stmt = $conn->prepare($sql);

// Bind the parameter to the statement
$stmt->bind_param("i", $id); // Assuming 'id' is an integer. Adjust the type ('i' for integer, 's' for string, etc.) accordingly if necessary

// Execute the prepared statement
$stmt->execute();

// Get the result set
$result = $stmt->get_result();

// Display the results
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Convert last updated date to formatted date
        $dateTime = new DateTime($row['last_updated']);
        $formattedDate = $dateTime->format("j F Y");

        echo "
        <div id='notificationDiv' class='container'>
            <div class='mt-5 card p-0 bg-white notification-result container mx-auto' id='searchResults'>
                <div class='card-head text-white p-5 py-3 mt-5 py-0' style='background-color:#1f2937 !important; border-radius: 10px; margin-left: 35px; margin-right: 35px;'>

                    <span class='fw-bold fs-3'>" . htmlspecialchars($row['label']) . "</span>
                    <p class='text-light mt-1'>Last Updated: " . $formattedDate . "</p>
                </div>
                
                <div class='card-body p-5' style='border-radius: 10px;'>
                <h3><span style=\"color: rgb(52, 73, 94);\">Details:</span></h3>
                <hr>
                <p>". preg_replace('/\s+/', ' ', str_replace(array("\r\n", "\r", "\n"), '', html_entity_decode($row['description']))) ."</p>


                    <hr>
                </div>
            </div>
        </div>";
    }
} else {
    echo "<p>No results found.</p>";
}

// Close the prepared statement and database connection
$stmt->close();
$conn->close();
include("includes/footer.php");
?>
