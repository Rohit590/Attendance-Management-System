<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "new_attendance_db";
$port = 3307;

$conn = mysqli_connect($servername, $username, $password, $database, $port);
if(!$conn){
    die("Connection failed❌ due to this error-->".mysqli_connect_error());
}

?>