

<?php
//completed
$conn = mysqli_connect("localhost", "YOUR_USERNAME", "YOUR_PASSWORD", "YOUR_DataBase");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>