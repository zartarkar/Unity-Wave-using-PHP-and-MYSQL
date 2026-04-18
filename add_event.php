<?php
// Include database connection
require_once('Dbconnect.php');

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debugging: Check what data is being sent via the form
    var_dump($_POST); // Temporary debugging statement

    // Retrieve form data
    $event_id = $_POST['event_id'];
    $date = $_POST['date'];
    $name = $_POST['name'];
    $capacity = $_POST['capacity'];
    $zip = $_POST['zip'];
    $house_no = $_POST['house']; 
    $road_no = $_POST['road_no'];
    $address = $_POST['address'];
    $sql = "INSERT INTO `event` (`event_id`, `date`, `name`, `capacity`, `zip`, `house_no`, `road_no`, `address`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $event_id, $date, $name, $capacity, $zip, $house_no, $road_no, $address);
    if ($stmt->execute()) {
        echo "<p style='color:green;'>Event added Successfully.</p>";
        header("Location: admin_dashboard.php?success=true");
        exit(); 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    header("Location: donor_register.php?error=missing_fields");
    exit(); 
}
?>
