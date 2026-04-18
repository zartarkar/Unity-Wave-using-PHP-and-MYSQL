<?php
// first of all, we need to connect to the database
require_once('Dbconnect.php');

// we need to check if the input in the form textfields are not empty
if(isset($_POST['username']) && isset($_POST['pass'] )){
	// write the query to check if this username and password exists in our database
	$u = $_POST['username'];
	$p = $_POST['pass'];
	echo "llll";
	$sql = "SELECT * FROM admin WHERE username = '$u' AND pass = '$p'";
	
	//Execute the query 
	$result = mysqli_query($conn, $sql);
	
	//check if it returns an empty set
	if(mysqli_num_rows($result) !=0 ){
	
		echo "LET HIM ENTER";
		header("Location: admin_dashboard.php");
	}
	else{
		echo "<p style='color:red;'>Invalid email or password. Please provide correct information Or wait for approval.</p>";
        header("Refresh: 3; URL=admin_login.php"); 
        exit(); // Make sure to exit after redirection

		
		
	}
	
}