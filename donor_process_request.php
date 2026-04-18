<?php
require_once("DBconnect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["approve"])) {
        $donor_id = $_POST["donor_id"];
        $sql = "UPDATE donar SET status = 'Approved' WHERE donor_id = '$donor_id'";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: donor_requests.php");
            exit();
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST["reject"])) {
        $donor_id = $_POST["donor_id"];        
        $sql = "DELETE FROM donar WHERE donor_id = '$donor_id'";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: donor_requests.php");
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    }
}
?>