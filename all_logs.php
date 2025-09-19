<?php
session_start();
include("includes/head.php");
include("includes/nav.php");

// Number of items per page
$itemsPerPage = 10;

// Get the current page number
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

// Calculate the offset for the SQL query
$offset = ($page - 1) * $itemsPerPage;

$query = "SELECT ul.*, m.name AS parent_menu_name 
          FROM update_logs AS ul 
          LEFT JOIN menus AS m ON ul.parent_menu = m.menu_id
          ORDER BY ul.last_updated DESC 
          LIMIT $itemsPerPage OFFSET $offset";

$result = mysqli_query($conn, $query);

// Pagination links
$totalItemsQuery = "SELECT COUNT(*) as total FROM update_logs";
$totalItemsResult = mysqli_query($conn, $totalItemsQuery);
$totalItems = mysqli_fetch_assoc($totalItemsResult)['total'];
$totalPages = ceil($totalItems / $itemsPerPage);


if (isset($_SESSION['message'])) {
    echo "<div id='autoCloseAlert' class='alert alert-success alert-dismissible fade show' role='alert'>" .
        $_SESSION['message'] .
        "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
    </div>";
    unset($_SESSION["message"]);
    echo "<script>
            setTimeout(function() {
                $('#autoCloseAlert').alert('close');
            }, 1000); // Close the alert after 1 second (1000 milliseconds)
          </script>";
}
?>



<style>
table{
    font-size:14px !important;
}
    .full-txt:hover {
        color: white;
        background-color: black !important;
        transition: 0.3s;
    }

    .full-txt {
        color: white;
        background-color: #93c5fd !important;
        border-radius: 10px;
        border: 4px solid white;
    }

    .view-details-link {
        color: #007bff;
        /* Blue color, you can change this */
        text-decoration: none;
        /* Remove underline */
        font-weight: bold;
        /* Make the text bold */
    }

    .view-details-link:hover {
        text-decoration: underline !important;
        /* Underline on hover */
    }

    .main {
        width: 95%;
    }
</style>
 <div id="alertsContainer"></div>
<center>
    
   
    <div class="main mt-5 mb-5 card p-0">
        <div style="background-color:#1f2937 !important;" class="card-head fs-5 text-white fw-bold p-3"><span>All Update
                Logs</span></div>

        <div class="pagination d-flex mx-auto align-items-center mt-3">
            <?php
            // First record button
            echo "<a class='pagination-btn text-decoration-none me-3' href='all_logs?page=1'><i class='fas me-2 fa-angle-double-left align-middle'></i>First</a>";

            // Previous record button
            if ($page > 1) {
                $prevPage = $page - 1;
                echo "<a class='pagination-btn text-decoration-none me-3' href='all_logs?page=$prevPage'><i class=' fas fa-angle-left'></i></a>";
            }

            // Page links
            for ($i = 1; $i <= $totalPages; $i++) {
                $activeClass = ($page == $i) ? 'active' : ''; // Add 'active' class if the current page
                echo "<a class='page-link $activeClass' href='all_logs?page=$i'>$i</a>";
            }

            // Next record button
            if ($page < $totalPages) {
                $nextPage = $page + 1;
                echo "<a class='pagination-btn text-decoration-none ms-3' href='all_logs?page=$nextPage'><i class='fas fa-angle-right'></i></a>";
            }

            // Last record button
            echo "<a class='pagination-btn text-decoration-none ms-3' href='all_logs?page=$totalPages'>Last<i class='fas ms-2 fa-angle-double-right align-middle'></i></a>";
            ?>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th class="text-nowrap">Parent Menu</th>
                        <th class="text-nowrap">Label/Sub Menu</th>
                       
                        <th colspan="2">Objective</th>
                        <th class="text-nowrap">Type</th>
                        <th class="text-nowrap">Date</th>
                         <th colspan="2" >Description</th>
                        <?php if (isset($_SESSION['admin'])){ ?>
                            <th class="text-nowrap text-center">Action</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                  
            
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr id='row-{$row['id']}'>";
        echo "<td class='text-nowrap'>" . $row["parent_menu_name"] . "</td>";
        echo "<td class='text-nowrap'>" . $row["label"] . "</td>";

        // Truncate notification to 50 characters
        $truncatedNotification = substr(strip_tags($row["notification"]), 0,100);
        echo "<td style='border-right:none !important;'>";
        echo $truncatedNotification . ".....";
        echo "</td>";

        echo "<td style='border-left:none !important; text-align: center;'> 
                <button style='white-space: nowrap; margin-bottom: 1em;' class='btn-small full-txt read-more-notification' data-fulltext='" . strip_tags($row["notification"]) . "'>Read More</button>
           
            </td>";

        echo "<td class='text-nowrap'>" . ucwords(str_replace('_', ' ', $row["type"])) . "</td>";

        // Format and display date
        $dateTime = new DateTime($row["last_updated"]);
        $formattedDate = $dateTime->format("d M Y");

        echo "<td class='text-nowrap'>" . $formattedDate . "</td>";

      // Inside the loop where you display log descriptions
echo "<td >
       <div class='d-flex'><button class='text-nowrap  btn-small mb-1 px-3 full-txt read-more' data-fulltext='" . nl2br(str_replace("\r\n", "", htmlspecialchars($row["description"]))) . "'>Read</button>
       <a class='fw-bold mt-1 view-details-link text-secondary' href='notification_details?id={$row['id']}' style='text-decoration: none;'>Details</a>
   </div></td>";
if (isset($_SESSION['admin'])) {

   echo "<td>";
        // Delete action column with red delete icon
        
               echo"

                    <center>
                        <button type='button' class='btn delete-item' data-id='" . $row["id"] . "' data-unique-id='" . $row["id"] . "'>
                            <i class='fas text-danger fa-trash-alt'></i>
                        </button>
                    </center>
                </td>";

            echo "</tr>";
        }
    }
} 
else {
                        echo "<tr><td colspan='9'>No Log items found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Read More Modal -->
    <div class="modal fade" id="readMoreModal" tabindex="-1" role="dialog" aria-labelledby="readMoreModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fs-5" id="readMoreModalLabel">Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Full text will be dynamically added here using JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Understood</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
   
</center>
 <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this item?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

<?php
include("includes/footer.php");

$conn->close();
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var readMoreButtons = document.querySelectorAll('.read-more');
    var readMoreNotificationButtons = document.querySelectorAll('.read-more-notification');
    var readMoreModal = document.getElementById('readMoreModal');

    // Event listener for Read More buttons
   // Event listener for Read More buttons
    function handleReadMore(button) {
        var fullText = button.getAttribute('data-fulltext');
        var modalBody = readMoreModal.querySelector('.modal-body');
        
        // Replace line breaks with a space in the full text
        var cleanedText = fullText.replace(/(\r\n|\n|\r)/gm, " ");
        
        modalBody.innerHTML = cleanedText;

        // Show the Read More Modal
        $('#readMoreModal').modal('show');
    }

    // Attach event listeners for Read More buttons
    readMoreButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            handleReadMore(this);
        });
    });

    // Attach event listeners for Read More notification buttons
    readMoreNotificationButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            handleReadMore(this);
        });
    });

    // Event listener for delete-item buttons
    $('.delete-item').click(function () {
        // Get the ID and unique identifier from the data-id attribute of the clicked button
        var itemId = $(this).attr('data-id');
        var uniqueId = $(this).attr('data-unique-id');

        // Set up the event listener for the confirm delete button in the modal
        $('#confirmDeleteBtn').off('click').on('click', function () {
            $.ajax({
                url: 'logs/delete_log_item?id=' + itemId,
                type: 'GET',
                success: function (response) {
                    console.log(response); // Log the response to the console
                    if (response === 'success') {
                        // Remove the row from the table using the unique identifier
                        $('#row-' + uniqueId).remove();
                        showAlert('Item deleted successfully.', 'success');
                    } else {
                        showAlert('Failed to delete the item.', 'danger');
                    }
                    // Hide the modal
                    $('#confirmDeleteModal').modal('hide');
                },
                error: function () {
                    showAlert('An error occurred while processing your request.', 'danger');
                    // Hide the modal in case of an error
                    $('#confirmDeleteModal').modal('hide');
                }
            });
        });

        // Show the confirmation modal
        $('#confirmDeleteModal').modal('show');
    });

    // Function to show Bootstrap alert
    function showAlert(message, type) {
        var alertHtml = "<div class='alert alert-" + type + " alert-dismissible fade show' role='alert'>" +
            message +
            "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>" +
            "</div>";
        $('#alertsContainer').html(alertHtml);
    }
});

</script>

