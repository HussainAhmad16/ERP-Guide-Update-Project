<?php
session_start();
include("includes/head.php");
include("includes/nav.php");
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the entered password from the form
    $enteredPassword = $_POST["password"];

    // Stored password (replace this with your actual password)
    $storedPassword = "passkey2024";

    // Check if the entered password matches the stored password
    if ($enteredPassword == $storedPassword) {
        // Set the session variable for admin
        $_SESSION["admin"] = true;

        // Redirect to a page for logged-in users (change this URL)
        echo "<script>window.location.href = 'index';</script>";
        exit();
    } else {
        // Passwords do not match
        $error = "Incorrect password. Please try again.";
    }
}
?>

<style>
    
.custom-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 30%;
        }

        .custom-form {
            max-width: 300px;
            margin: 0 auto;
        }

        .custom-label {
            display: block;
            font-weight: bold;
            background-color:#93c5fd;
            color:white;
               border-radius: 6px 6px 0px 0px;
        }

        .custom-input {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 0px 0px 6px 6px;
        }

        .custom-button {
            background-color: #93c5fd;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition:0.5s;
        }

        .custom-button:hover {
            background-color: black;
        }

        .error-message {
            color: #d9534f;
            margin-top: 10px;
        }
    </style>
<center>
 <div class="custom-container mt-5">
  
   <form class="custom-form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
     <label class="custom-label" for="password">Admin Key:</label>
     <input class="custom-input" type="password" name="password" required>
      <p style="font-size:15px;" class="text-secondary  fw-bold">You Have To Enter the admin verification key before entering the admin mode</p>
    <button class="custom-button" type="submit">
  <i class="fas fa-key"></i> Submit
</button>

   </form>

   <?php
   // Display error message if there is one
   if (isset($error)) {
     echo "<p class='error-message'>$error</p>";
   }
   ?>
 </div>
</center>


<?php include "includes/footer.php"; ?>
