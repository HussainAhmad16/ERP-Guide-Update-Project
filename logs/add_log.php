<?php 
session_start();
include"../includes/head.php";
include"../includes/nav.php";
?>
<style>
.btn-submit{
border: none !important;
background-color: #93c5fd !important;
}</style>
<div class="container w-75 mt-4">
<div class="card">
    <div class="card-head text-white fs-4 p-3" style="background-color:#1f2937 !important;">
    <span>Add Log</span>
</div>
<div class="card-body">
    <!-- Form to add a new menu item -->
    <form action="logs/add_log_process" method="post">
       

<?php 
$query = "SELECT menu_id, name FROM menus";
$result = mysqli_query($conn, $query);
 ?>


        <div class="mb-3">
            <label for="menuLabel" class="form-label">Parent Menu:</label>
            
            <select class="form-select" name="menu_id" id="menu_id">
    <?php 
    while ($row = mysqli_fetch_assoc($result)) {
        $menu_id = $row['menu_id'];
        $name = $row['name'];
        echo "<option value='$menu_id'>$name</option>";
    }
    ?>
</select>


        </div>

        <div class="mb-3">
            <label for="menuLabel" class="form-label">Label:</label>
            <input type="text" class="form-control" id="menuLabel" name="logLabel">
        </div>
        <div class="mb-3">
            <label for="logDescription" class="form-label">Detail Description:</label>
            <textarea class="form-control" id="logDescription" name="logDescription" rows="3" ></textarea>
        </div>
        <div class="mb-3">
            <label for="notification" class="form-label">Summarize Objective:</label>
            <textarea class="form-control" id="notification" name="notification" rows="3" ></textarea>
        </div>
   <div class="mb-3">
        <label for="logType" class="form-label">Log Type:</label>
        <select class="form-select" id="logType" name="logType" onchange="checkOther(this)">
            <option value="new_feature">New Feature</option>
            <option value="bug_fix">Bug Fix</option>
            <option value="enhancement">Enhancement</option>
            <option value="other">Other</option>
        </select>
        <!-- Input field for "Other" log type -->
        <input type="text" class="form-control mt-2" id="otherLogTypeInput" name="otherLogType" placeholder="Enter other log type" style="display: none;">
    </div>
 <div class="mb-3">
                    <label for="logDate" class="form-label">Log Date:</label>
                    <input type="date" class="form-control" id="logDate" name="logDate">
                </div>

<script>
   function checkOther(select) {
        var otherLogTypeInput = document.getElementById("otherLogTypeInput");
        if (select.value === "other") {
            otherLogTypeInput.style.display = "block"; // Show input field for "Other"
        } else {
            otherLogTypeInput.style.display = "none"; // Hide input field for other log types
        }
    }
</script>

        <button type="submit" class="btn text-white btn-submit">Add Item</button>
    </form>
    </div></div>
</div>

<script src="https://cdn.tiny.cloud/1/fltwp4daogj9fhoggwrixhbquq0efhuhyccxurkwhj0n8xp8/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#logDescription',
    height: 300,
    plugins: 'link lists',
    toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link',
  });

</script>

<?php include"../includes/footer.php" ?>
