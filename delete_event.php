<?php
require_once("DBconnect.php");

if(isset($_GET['id'])) {
    $eventId = $_GET['id'];
    $sql = "DELETE FROM event WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $eventId);
    
    if ($stmt->execute()) {
        header("Location: show_events_admin.php");
        exit();
    } else {
        echo "Error deleting event: " . $conn->error;
    }
} else {
    echo "Event ID not provided";
}
?>
