<?php
session_start();
include("../includes/head.php");
include("../includes/nav.php");

?>
<?php

if (isset($_SESSION["message"])) {
    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>" .
        $_SESSION["message"] .
        " <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
      </div>";

    unset($_SESSION["message"]);
 
    echo "<script>
        setTimeout(function() {
            $('.alert').alert('close');
        }, 2000);
    </script>";
}


?>
<div id="alertsContainer"></div>
<div class="container w-50 mt-5 card p-0">
    <div style="background-color:#1f2937 !important;" class="card-head fs-5 text-white text-center fw-bold p-3">
        <span>All Menus</span>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Menu Name</th>
                    <th>Created At</th>
                    <?php if(isset($_SESSION['admin'])): ?><th class="text-center">Action</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch data from the menus table
                $query = "SELECT * FROM menus";
                $result = mysqli_query($conn, $query);

                // Display menu items in the table
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row["name"] . "</td>";
                        echo "<td>" . $row["created_at"] . "</td>";
                        if(isset($_SESSION['admin'])) {
                            echo "<td class='text-center'>
                                    <button class='btn delete-menu' data-id='{$row['menu_id']}'>  <i class='fas text-danger fa-trash-alt'></i></button>
                                  </td>";
                        }
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No menu items found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Bootstrap modal for confirmation -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <strong><span id="menuName"></span></strong>?
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<?php
include("../includes/footer.php");

// Close the database connection
$conn->close();
?>


<script>
$(document).ready(function(){
    $('.delete-menu').click(function(){
        var menuId = $(this).data('id');
        var menuName = $(this).data('name');
        
        // Set the menu name in the confirmation modal
        $('#menuName').text(menuName);

        // Show the confirmation modal
        $('#confirmDeleteModal').modal('show');

        // Handle delete confirmation
        $('#confirmDeleteBtn').off('click').on('click', function(){
            $.ajax({
                url: 'menus/delete_menu.php',
                type: 'POST',
                data: { menu_id: menuId },
                success: function(response) {
                    if (response === 'success') {
                        // Remove the row from the table
                        $('.delete-menu[data-id="' + menuId + '"]').closest('tr').remove();
                        showAlert('Menu item deleted successfully.', 'success');
                    } else {
                        showAlert('Failed to delete the menu.', 'danger');
                    }
                    $('#confirmDeleteModal').modal('hide');
                },
                error: function() {
                    showAlert('An error occurred while processing your request.', 'danger');
                }
            });
        });
    });

    // Function to show Bootstrap alert
    function showAlert(message, type) {
    var alertHtml = "<div class='alert alert-" + type + " alert-dismissible fade show' role='alert'>" +
                    message +
                    "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>" +
                    "</div>";
    $('#alertsContainer').html(alertHtml);

    // Auto close the alert after 2 seconds
    setTimeout(function() {
        $('.alert').alert('close');
    }, 2000);
}


});
</script>
