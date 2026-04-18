<?php
require_once('dbconnect.php');
if(isset($_POST['email']) && isset($_POST['pass'] )){
	$u = $_POST['email'];
	$p = $_POST['pass'];
	$sql =  $sql = "DELETE FROM donar WHERE Email = '$u' AND Password = '$p' AND status = 'Approved'";
	$result = mysqli_query($conn, $sql);
	if ($result) {
      if(mysqli_affected_rows($conn) > 0) {
	
		echo "LET HIM ENTER";
		header("Location: donor_login.php");
	}
	else{
		echo "wrong pass or email";
		header("Location: donor_deleting.php");
        
       

		
		
	}
	
}
}
?>
