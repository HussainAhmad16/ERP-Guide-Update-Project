<style>
  #resultDiv {
    height: 100%;
    padding: 20px;
    /* background: #424769; */
    border-radius: 10px; 
    /* border: solid 5px; */
 display: none;
 margin-top: 30px !important;
  }
 
  .child-result{
    border: solid 3px;
    border-radius: 10px;
    
  }
  #search-btn{
    background: #93c5fd;
    color:white;
    border-radius: 0px 0px 0px 0px;
   border: 2px white
  }
  #search-btn:hover{
    color: black;
    background:white;
   
  }
    #clear-btn{
 margin-left:0px !important;
    color:white;
    border-radius: 0px 0px 0px 0px;
   border: 2px white
  }
  #clear-btn:hover{
    color: black;
    background:white;
   
  }
  .search-form-control {
    border: none;
    border-radius: 10px 0 0 10px; 
    padding: 2px 5px 5px 10px;
    width: 300px !important; 
  }
  #card-body{
    border-radius: 50px !important;
  }

  

 
  .navbar-brand {
    font-size: 1.5rem; 
    color:#93c5fd; 
    text-decoration: none;
    padding: 10px 15px; 
    border-radius: 5px;
    background: none;
    
  
  }
  .logout {
      color: red; 
      text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.8); 
    }
.under-border{
    border:5px 5px 5px 5px solid yellow !important  ;
}
  nav {
      background-color:#1f2937 !important; 
    }

 
    .full-txt:hover {
        color: white;
          background-color: black !important;
    }

    .full-txt {
        color: white;
        background-color: #c3a46d !important;
        border-radius: 10px;
        border:4px solid white;
    }
      .view-details-link {
        color: #007bff; /* Blue color, you can change this */
        text-decoration: none; /* Remove underline */
        font-weight: bold; /* Make the text bold */
     
    }

    .view-details-link:hover {
        text-decoration: underline; /* Underline on hover */
    }
    

</style>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index"><span class="text-white">ERP</span> Update Logs</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarScroll">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?php echo ($_SERVER['PHP_SELF'] == '/index.php') ? 'active' : ''; ?>" href="index">
            <i class="fas fa-home"></i> Home
          </a>
        </li>
        <?php if(isset($_SESSION['admin'])): ?>
        <li class="nav-item">
          <a class="nav-link <?php echo (strpos($_SERVER['PHP_SELF'], 'menus/add_menu') !== false) ? 'active' : ''; ?>" href="menus/add_menu">Add Menu</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo (strpos($_SERVER['PHP_SELF'], 'logs/add_log') !== false) ? 'active' : ''; ?>" href="logs/add_log">Add Log</a>
        </li>
      
        <?php endif; ?>
        <li class="nav-item">
          <a class="nav-link <?php echo (strpos($_SERVER['PHP_SELF'], 'menus/all_menus') !== false) ? 'active' : ''; ?>"" href="menus/all_menus">All Menus</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($_SERVER['PHP_SELF'] == '/all_logs.php') ? 'active' : ''; ?>" href="all_logs">All Logs</a>
        </li>
       
        <?php if(!isset($_SESSION['admin'])): ?>
         
        <li class="nav-item">
          <a class="nav-link <?php echo ($_SERVER['PHP_SELF'] == '/login.php') ? 'active' : ''; ?>" href="login">Admin</a>
        </li>
        <?php endif; ?>
      </ul>
    <form method="GET" class="ms-auto" id="searchForm" onsubmit="searchData(); return false;">
      

        <div class="input-group">
            <input type="text" id="searchInput" name="q" class="form-control search-form-control" list="menuList" placeholder="Search....">
            <div class="input-group-append">
            
            <button type="submit" id="search-btn" class="btn me-0 btn-primary">
    <i class="fas fa-search"></i>
</button>
 <button type="button" id="clear-btn" class="btn ms-0 btn-secondary">
                <i class="fas fa-times"></i>
            </button>
            </div>
        </div>
      </form>
      <?php if(isset($_SESSION['admin'])): ?>
      <ul class="navbar-nav ms-2 mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link logout <?php echo ($_SERVER['PHP_SELF'] == '/logout.php') ? 'active' : ''; ?>" href="logout">
            <i class="fas fa-sign-out-alt"></i>
          </a>
        </li>
      </ul>
      <?php endif; ?>
    </div>
  </div>
</nav>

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

<div id="searchResult"></div>
<script>
$(document).ready(function(){
    // Event handler for search button click
    $('#search-btn').on('click', function(event){
        event.preventDefault();
        searchData();
    });

    // Event handler for clear button click
    $('#clear-btn').on('click', function(event){
        $('#searchInput').val('');
        searchData(); // Optionally call searchData() if you want to clear search results
    });

    // Event handler for input field content changes
    $('#searchInput').on('input', function(){
        searchData();
    });

    // Function to perform the search
    function searchData() {
        var searchText = $('#searchInput').val().trim();

        if(searchText !== '') {
            $.ajax({
                url: 'search.php',
                method: 'POST',
                data: { searchText: searchText },
                success: function(response) {
                    $('#searchResult').html(response);
                },
                error: function(xhr, status, error) {
                    console.error("Error occurred while processing the request:", error);
                    $('#searchResult').html('<div class="error">An error occurred while processing your request. Please try again later.</div>');
                }
            });
        } else {
            $('#searchResult').html('');
        }
    }
});
</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

