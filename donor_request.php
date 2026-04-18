<?php
// Include database connection
require_once('dbconnect.php');

// Check if the request contains a valid donor_id parameter
if (isset($_GET['donor_id'])) {
    $donor_id = $_GET['donor_id'];

    // Update donor status from 'Pending' to 'Approved'
    $update_sql = "UPDATE donor SET status = 'Approved' WHERE donor_id = '$donor_id'";
    $update_result = mysqli_query($conn, $update_sql);

    if ($update_result) {
        // Status updated successfully
        echo "Donor status updated to Approved for donor ID: $donor_id";
    } else {
        // Error updating status
        echo "Failed to update donor status.";
    }
} else {
    // No valid donor_id parameter provided
    echo "Invalid request. Missing donor ID.";
}

// Close database connection
mysqli_close($conn);
?>