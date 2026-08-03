<?php
// db.php
$servername = "localhost";
$username = "root"; // Apna database username dalein
$password = ""; // Apna database password dalein
$dbname = "pwc";

// Connection create karna
$conn = new mysqli($servername, $username, $password, $dbname);

// Connection check karna
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>