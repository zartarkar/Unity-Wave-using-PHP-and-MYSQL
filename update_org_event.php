<?php
require_once('dbconnect.php');
if(isset($_POST['email']) && isset($_POST['event_id'] )){
	$u = $_POST['email'];
	$p = $_POST['event_id'];
	$sql = "UPDATE organization SET Event = '$p' WHERE Email = '$u' AND status = 'Approved'";
	$result = mysqli_query($conn, $sql);
	
	if ($result) {
        
        if(mysqli_affected_rows($conn) > 0) {
	
		echo "Event added";
		
	}
	else{
		echo "wrong pass or email";
	//	header("Location: deleting.php");
        
       

		
		
	}
	
}
}
?>
