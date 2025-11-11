<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tejo_online";

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Error de conexión con MySQL: " . mysqli_connect_error());
}
// Note: setup.php will create the database and tables if not present.
mysqli_select_db($conn, $db);
?>