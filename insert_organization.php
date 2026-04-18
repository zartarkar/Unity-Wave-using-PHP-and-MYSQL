<?php
require_once('dbconnect.php');
if(isset($_POST['name']) && isset($_POST['noofpeople']) && isset($_POST['zip']) && isset($_POST['houseno']) && isset($_POST['roadno']) && isset($_POST['phn']) && isset($_POST['email']) && isset($_POST['pass'])){
	$n = $_POST['name'];
	$no = $_POST['noofpeople'];
	$z = $_POST['zip'];
	$h = $_POST['houseno']; 
	$r = $_POST['roadno']; 
	$phn = $_POST['phn']; 
	$e = $_POST['email']; 
	$p = $_POST['pass']; 
	$s = 'Pending';
	
	
	
	//echo "Inseted Successfullllllllllllllly";
	

    $sql = "INSERT INTO `organization` (`Org_id`, `Name`, `Email`, `Pass`, `No_of_people`, `Zip`, `House_No`, `Road_No`, `Phone_no`,  `Event`, `Status`) VALUES ('', '$n', '$e', '$p', '$no', '$z', '$h', '$r', '$phn','','$s')";
	$result = mysqli_query($conn, $sql);
	if(mysqli_affected_rows($conn)){
	
		echo "YOUR REQUEST IS NOW BEING APPROVED";
		header("Location: org_index.php");
	}
	else{
		echo "Insertion Failed";
		
	}
	
}


?>