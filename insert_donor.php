<?php
require_once('Dbconnect.php');

if (
    isset($_POST['name']) && 
    isset($_POST['nid']) && 
    isset($_POST['zip']) && 
    isset($_POST['house_no']) && 
    isset($_POST['road_no']) && 
    isset($_POST['email']) && 
    isset($_POST['password']) && 
    isset($_POST['phone'])
) {
    $name = $_POST['name'];
    $nid = $_POST['nid'];
    $zip = $_POST['zip'];
    $house_no = $_POST['house_no']; 
    $road_no = $_POST['road_no']; 
    $email = $_POST['email']; 
    $password = $_POST['password']; 
    $phone = $_POST['phone']; 

    $sql = "INSERT INTO `donar` (`Name`, `Password`, `Nid`, `donor_id`, `Email`, `Phone`, `zip`, `road_no`, `house_no`, `event`, `status`) VALUES ('$name', '$password', '$nid', '', '$email', '$phone', '$zip', '$road_no', '$house_no', 'No event', 'Pending')";
    
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        header("Location: DONOR.php?success=true");
        
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
} else {
    header("Location: donor_register.php?error=missing_fields");
    
}
?>
