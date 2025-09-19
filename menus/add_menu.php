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
<div class="container w-50 mt-4">
<div class="card">
    <div class="card-head text-white fs-4 p-3" style="background-color:#1f2937 !important;">
    <span>Add Menu Item</span>
</div>
<div class="card-body">
    <!-- Form to add a new menu item -->
    <form action="menus/add_menu_process" method="post">
        <div class="mb-3">
            <input type="text" class="form-control" id="menuLabel" name="menuName" placeholder="Enter Menu Name">
        </div>
      
        <button type="submit" class="btn text-white btn-submit">Add Menu</button>
    </form>
    </div></div>
</div>

<?php include"../includes/footer.php" ?>
