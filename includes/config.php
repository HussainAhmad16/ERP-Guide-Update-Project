<?php
// session_start();
$host = "localhost"; /* Host name */
$user = "hussain_adnan"; /* User */
$password = "Adandar@9"; /* Password */
$dbname = "hussain_erp_guide"; /* Database name */
$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection error: " . mysqli_connect_error());
}

// Set UTF-8 character set
mysqli_set_charset($conn, "utf8");


?>
