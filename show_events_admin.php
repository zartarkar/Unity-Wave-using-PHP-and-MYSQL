<?php
// DB connection
require_once("DBconnect.php");

// Query to fetch events
$sql = "SELECT * FROM event";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="About the site"/>
    <meta name="author" content="Author name"/>
    <title>Event List</title>

    <!-- Core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <link href="css/main.css" rel="stylesheet"/>

    <style>
        /* Custom CSS */
        body {
            font-family: Arial, sans-serif;
            background-image: url('https://media.istockphoto.com/id/1477731413/photo/volunteers-hands-stacking-in-a-circle.jpg?s=1024x1024&w=is&k=20&c=iTcqh1BYkeaX15EQkumP7BldgT1hw6rFF_9HuHvbEX0='); /* Replace 'your_image_url.jpg' with the URL of your desired image */
			
            background-color: #f8f9fa;
            color: #343a40;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #F8A488;
            padding: 20px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }
        .navbar-nav {
            display: flex;
            justify-content: flex-end;
        }
        .nav-link {
            color: #fff;
            font-size: 18px;
            margin-left: 20px;
            text-decoration: none;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 0 20px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .event-box {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .event-title {
            font-size: 20px;
            font-weight: bold;
            color: #F2674A;
            margin-bottom: 10px;
        }
        .event-info {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .event-buttons {
            margin-top: 10px;
        }
        .event-buttons button {
            margin-left: 10px;
        }
    </style>
</head>
<body> 
    <!-- Header -->
    <div class="header">
        <div>
            <a href="#" class="navbar-brand">UNITY WAVE</a>
        </div>
        <div class="navbar-nav">
            <a href="admin_login.php" class="nav-link">Admin</a> 
            <a href="DONOR.php" class="nav-link">Donor</a> 
            <a href="org_index.php" class="nav-link">Organizations</a> 
            <a href="only_event.php" class="nav-link">Events</a> 
        </div>
    </div>

    <!-- Event List Section -->
    <section>
        <div class="container">
            <div class="title">All Events List</div>
            
            <?php 
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
            ?>
            <div class="event-box"> 
                <div class="event-title"><?php echo $row['name']; ?></div>
                <div class="event-info"><strong>Event ID:</strong> <?php echo $row['event_id']; ?></div>
                <div class="event-info"><strong>Date:</strong> <?php echo $row['Date']; ?></div>
                <div class="event-info"><strong>Capacity:</strong> <?php echo $row['capacity']; ?></div>
                <div class="event-info"><strong>Address:</strong> <?php echo $row['Address']; ?></div>
                <div class="event-buttons">
                    <a href="edit_event.php?id=<?php echo $row['event_id']; ?>" class="btn btn-primary">Edit</a>
                    <a href="delete_event.php?id=<?php echo $row['event_id']; ?>" class="btn btn-danger">Delete</a>
                </div>
            </div>
            <?php 
                }                   
            }
            ?>
        </div>
    </section>

    <!-- Your existing script includes -->
</body> 
</html>
