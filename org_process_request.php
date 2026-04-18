<?php
require_once("DBconnect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["approve"])) {
        $org_id = $_POST["Org_id"];
        
        $sql = "UPDATE organization SET Status = 'Approved' WHERE Org_id = '$org_id'";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: organization_requests.php");
            exit();
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    }
    
    if (isset($_POST["reject"])) {
        $org_id = $_POST["Org_id"];
        
        $sql = "DELETE FROM organization WHERE Org_id = '$org_id'";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: organization_requests.php");
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    }
}
?>
