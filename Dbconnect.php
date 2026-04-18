<?php
$servername = "sql310.infinityfree.com";
$username = "if0_41294939";
$password = "shma2002";
$dbname = "if0_41294939_unitywave";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
	die("connection Failed" . $conn->connect_error);
}
else {
	mysqli_select_db($conn, $dbname);
	echo "connection succesful";
}




?>