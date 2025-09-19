<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("includes/head.php");
include("includes/nav.php");
?>
<style>
  body {
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
  }

  .notification-card {
    background-color: #ffffff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    margin: 10px 0;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    cursor: pointer;
  }

  .notification-title {
    font-size: 18px;
    font-weight: bold;
    color: #333;
  }

  .notification-details {
    font-size: 14px;
    color: #777;
    margin-bottom: 10px;
  }

  .notification-text {
    font-size: 16px;
    color: #555;
    display: none;
  }

  .pagination {
    display: flex;
    justify-content: center;
    margin-top: 20px;
  }

  .page-link {
    padding: 8px 12px;
    margin: 0 5px;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
  }

  .pagination-btn {
    margin: 0 5px;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
  }
  .view-details-link {
        color: #007bff; 
        text-decoration: none; /* Remove underline */
        font-weight: bold; /* Make the text bold */
    }

    .view-details-link:hover {
        text-decoration: underline; /* Underline on hover */
    }
    .truncated-notification {
    font-size: 14px;
    color: #555;
    margin-bottom: 10px;
}
.btn-quick-view:hover{
    background:#1f2937 !important;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var notificationCards = document.querySelectorAll('.notification-card');

        notificationCards.forEach(function (card) {
            // Handle click on the whole notification card
            card.addEventListener('click', function () {
                var notificationText = card.querySelector('.notification-text').innerText;

                // Set the content of the Bootstrap modal
                document.getElementById('notificationText').innerHTML = notificationText;

                // Show the Bootstrap modal
                var notificationModal = new bootstrap.Modal(document.getElementById('notificationModal'));
                notificationModal.show();
            });

            // Handle click on the quick view button
            var quickViewButton = card.querySelector('.btn-quick-view');
            quickViewButton.addEventListener('click', function (event) {
                // Prevent the click on the whole card from triggering as well
                event.stopPropagation();

                var notificationText = quickViewButton.getAttribute('data-notification-text');

                // Set the content of the Bootstrap modal
                document.getElementById('notificationText').innerHTML = notificationText;

                // Show the Bootstrap modal
                var notificationModal = new bootstrap.Modal(document.getElementById('notificationModal'));
                notificationModal.show();
            });
        });
    });
</script>




<?php


// Assuming you have a database connection established
// Include your database connection code here

// Number of items per page
$itemsPerPage = 5;

// Get the current page number
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Calculate the offset for the SQL query
$offset = ($page - 1) * $itemsPerPage;

$query = "SELECT * FROM update_logs ORDER BY last_updated DESC LIMIT $itemsPerPage OFFSET $offset";
$result = mysqli_query($conn, $query);

// Pagination links
$totalItemsQuery = "SELECT COUNT(*) as total FROM update_logs";
$totalItemsResult = mysqli_query($conn, $totalItemsQuery);
$totalItems = mysqli_fetch_assoc($totalItemsResult)['total'];
$totalPages = ceil($totalItems / $itemsPerPage);

echo "<div class='pagination d-flex align-items-center'>";
// First record button
echo "<a class='pagination-btn text-decoration-none' href='?page=1'><i class='fas fa-angle-double-left align-middle'></i> First</a>";

// Previous record button
if ($page > 1) {
    $prevPage = $page - 1;
    echo "<a class='pagination-btn text-dcoration-none' href='?page=$prevPage'><i class='fas fa-angle-left align-middle'></i></a>";
}

// Page links
for ($i = 1; $i <= $totalPages; $i++) {
  $activeClass = ($page == $i) ? ' active' : ''; // Add 'active' class if current page
  echo "<a class='page-link$activeClass' href='?page=$i'>$i</a>";
}


// Next record button
if ($page < $totalPages) {
    $nextPage = $page + 1;
    echo "<a class='pagination-btn text-dcoration-none' href='?page=$nextPage'><i class='fas fa-angle-right align-middle'></i></a>";
}

// Last record button
echo "<a class='pagination-btn text-decoration-none ' href='?page=$totalPages'>Last <i class='fas fa-angle-double-right align-middle'></i></a>";

echo "</div><hr>";



// Check for updates
while ($row = mysqli_fetch_assoc($result)) {
    $label = $row['label'];
    $type = $row['type'];
    $type = ucwords(str_replace('_', ' ', $type));
    $id = $row['id'];
    $notification = $row['notification'];
    $lastUpdated = $row['last_updated'];

    // Truncate the notification text to show only 20 characters
    $truncatedNotification = strlen($notification) > 20 ? substr($notification, 0, 200) . '...' : $notification;

    // Convert last updated date to formatted date
    $dateTime = new DateTime($lastUpdated);
    $formattedDate = $dateTime->format("j F Y"); // Include year in the format

    // Check if there's an update
    echo "<center><div class='notification-card container p-0'>
        <div style=' background-color:#1f2937 !important;' class='notification-title p-3 text-white card-head '>$type : $label</div>
        <div class='card-body p-3'>
            <div class='notification-details fw-bold'>$formattedDate</div><hr class='w-25'>
            <div class='notification-text'>$notification</div>
            <p class='truncated-notification'>$truncatedNotification</p>
            
            <a href='notification_details?id={$row['id']}' class='view-details-link'>
                View Details
            </a>
           
            <span style='background: #93c5fd;' class='btn btn-sm text-white ms-2 btn-quick-view' data-toggle='modal' data-target='#notificationModal' data-notification-text='$notification'>
                View Objective
            </span>
        </div>
    </div>
    <hr class='w-50 text-center mx-auto d-block'></center>";
}




include("includes/footer.php");?>

<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="notificationModalLabel">Objective !</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="notificationText"></div>
    </div>
  </div>
</div>

