
<?php
require_once('dbconnect.php');
if(isset($_POST['email']) && isset($_POST['pass'] )){
	$u = $_POST['email'];
	$p = $_POST['pass'];
	$sql = "SELECT * FROM organization WHERE Email = '$u' AND pass = '$p' AND status = 'Approved'";
	$result = mysqli_query($conn, $sql);
	if(mysqli_num_rows($result) !=0 ){
	
		echo "LET HIM ENTER";
		header("Location: claim.php");
	}
	else{
		echo "<p style='color:red;'>Invalid email or password. Please provide correct information Or wait for approval.</p>";
        header("Refresh: 3; URL=organization_login.php"); 
        exit(); 
		
		
	}
	
}


?>