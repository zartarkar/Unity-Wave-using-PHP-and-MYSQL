<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once("DBconnect.php");
    $eventId = $_POST['event_id'];
    $date = $_POST['date']; // 
    $name = $_POST['name'];
    $capacity = $_POST['capacity'];
    $zip = $_POST['zip'];
    $road_no = $_POST['road_no'];
    $house_no = $_POST['house'];
    $sql = "UPDATE event SET Date=?, name=?, capacity=?, zip=?, road_no=?, house_no=? WHERE event_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $date, $name, $capacity, $zip, $road_no, $house_no, $eventId);
    if ($stmt->execute()) {
     
        echo "Event details updated successfully";
    } else {
        echo "Error updating event details: " . $stmt->error;
    }

  
    $stmt->close();
    $conn->close();
}
?>
