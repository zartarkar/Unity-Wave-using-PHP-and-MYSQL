<?php
// Start session to check if admin is logged in
session_start();

// Check if admin is logged in, if not, redirect to login page
if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Include database connection
require_once('Dbconnect.php');

// Query to fetch admin's name and ID from the database
$sql = "SELECT name, id, email, phone_number FROM admin WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $_SESSION['admin_username']);
$stmt->execute();
$result = $stmt->get_result();

// Fetch admin's name, ID, email, and phone number from the result
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $name = $row["name"];
    $id = $row["id"];
    $email = $row["email"];
    $phone_no = $row["phone_number"];
} else {
    $name = "Unknown";
    $id = "Unknown";
    $email = "Unknown";
    $phone_no = "Unknown";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
<style>
body {
    background-image: url('https://img.freepik.com/free-vector/elegant-white-background-with-shiny-lines_1017-17580.jpg?w=740&t=st%3D1713970568~exp%3D1713971168~hmac%3D8290a6a242f1893cc0993bcd5a2d58644270be0fff7fbe73d4fac3b764c204fc&fbclid=IwZXh0bgNhZW0CMTAAAR1IWu9t6NsyjulxXCFMCvTIKXNGEzU1vG0O7NOtYHMV0CMJts3PxTrAu7s_aem_AWqDhneBdyMEqiu7LXGfvjPe1LhqR0tJx6E0Z_T8_chcMbTSBgeasdnJifeR53wRUO4md9szkFugz4jhMdNrm_FA');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: #fff; /* Set default text color to white */
}  

#header {
    text-align: center;
    color: #F2674A;
}

.admin-info {
    color: #000000; /* Change admin info text color to black */
    background-color: rgba(255, 255, 255, 0.5); /* Add background color with opacity */
    padding: 10px; /* Add padding for better readability */
}

.dashboard-section {
    color: #000000; /* Change section text color to black */
    background-color: rgba(255, 255, 255, 0.5); /* Add background color with opacity */
    padding: 20px; /* Add padding for better readability */
}

.dashboard-section h3 {
    font-weight: bold;
}

.col-md-2, .col-md-10 {
    padding: 10px; /* Add padding for better readability */
}

.item-box {
    background-color: #ffffff; /* White background for item box */
    color: #000000; /* Black text color for item box */
    border: 1px solid #ccc; /* Add border for item box */
    padding: 10px; /* Add padding for item box */
    margin-bottom: 10px; /* Add margin bottom for item box */
}
</style>
</head>
<body>

<section id="header">
    <div class="row">  
        <div class="col-md-2" style="font-size: 30px; color: #F2674A; font-weight: bold;">UNITY WAVE</div>
        <div class="col-md-10" style="text-align: right;"> 
            <a href="index.php"> Home </a>
			<a href="show_events_admin.php"style="margin-left: 15px;"> Events </a>			
            <a href="admin_logout.php" style="margin-left: 15px;"> LOGOUT </a> 
        </div>
    </div>
</section>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3 admin-info">
            <h5>Admin Name: <?php echo $name; ?></h5>
            <p>ID: <?php echo $id; ?></p>
            <p>Email: <?php echo $email; ?></p>
            <p>Phone No: <?php echo $phone_no; ?></p>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-md-4 dashboard-section">
            <h3>Events</h3>
            <!-- Add event-related content here -->
            <button class="btn btn-primary mb-3" id="addEventBtn">Add Event</button>
            <form id="addEventForm" style="display: none;" action="add_event.php" method="post">
                <div class="form-group">
                    <label for="event_id">Event ID:</label>
                    <input type="text" class="form-control" id="event_id" name="event_id" required>
                </div>
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" class="form-control" id="date" name="date" required>
                </div>
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="capacity">Capacity:</label>
                    <input type="number" class="form-control" id="capacity" name="capacity" required>
                </div>
                <div class="form-group">
                    <label for="zip">Zip:</label>
                    <input type="text" class="form-control" id="zip" name="zip" required>
                </div>
                <div class="form-group">
                    <label for="house">House:</label>
                    <input type="text" class="form-control" id="house" name="house" required>
                </div>
                <div class="form-group">
                    <label for="road_no">Road No.:</label>
                    <input type="text" class="form-control" id="road_no" name="road_no" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
        <div class="col-md-4 dashboard-section">
            <h3>Donor</h3>
            <div class="col-md-4">
                <!-- Add donor-related content here -->
                <a href="donor_requests.php" class="btn btn-primary">Donor Requests</a>
            </div>
        </div>
        <div class="col-md-4 dashboard-section">
            <h3>Organization</h3>
            <div class="col-md-4">
                <!-- Add organization-related content here -->
                <a href="organization_requests.php" class="btn btn-primary">Organization Requests</a>
            </div>
        </div>
    </div>

    <!-- Items Section -->
    <div class="row">
        <div class="col-md-4 dashboard-section">
            <h3>Items</h3>
            <?php
            // Query to fetch items from the database
            $sql_items = "SELECT item_type, quantity, status FROM items";
            $result_items = $conn->query($sql_items);

            // Check if there are any items
            if ($result_items->num_rows > 0) {
                // Output data of each row
                while($row_items = $result_items->fetch_assoc()) {
                    // Display item details in a box
                    echo '<div class="item-box">';
                    echo '<p>Item Type: ' . $row_items["item_type"] . '</p>';
                    echo '<p>Quantity: ' . $row_items["quantity"] . '</p>';
                    echo '<p>Status: ' . $row_items["status"] . '</p>';
                    echo '</div>';
                }
            } else {
                echo "No items found";
            }
            ?>
        </div>
    </div>
	<!-- Insert Button -->
	<div class="row">
    <div class="col-md-4">
        <a href="add_item.php" class="btn btn-primary">Insert</a>
    </div>
	</div>

</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<!-- Add your custom JavaScript if needed -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Add event listener to the "Add Event" button
    document.getElementById("addEventBtn").addEventListener("click", function() {
        // Toggle the display of the add event form
        var addEventForm = document.getElementById("addEventForm");
        if (addEventForm.style.display === "none") {
            addEventForm.style.display = "block";
        } else {
            addEventForm.style.display = "none";
        }
    });
});
</script>
</body>
</html>