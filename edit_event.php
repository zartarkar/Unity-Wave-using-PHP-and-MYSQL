<?php
require_once("DBconnect.php");

if(isset($_GET['id'])) {
    $eventId = $_GET['id'];
    $sql = "SELECT event_id, name, capacity, zip,road_no,house_no,Date FROM event WHERE event_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $eventId);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
       $stmt->bind_result($event_id, $name, $capacity, $zip, $road_no, $house_no,$date);
       $stmt->fetch();
    } else {
        echo "Event not found";
        exit();
    }
}
?>

<form action="update_event.php" method="post" class="mt-4 p-4 border rounded bg-light">

    <input type="hidden" name="event_id" value="<?php echo $eventId; ?>">

    <div class="form-group">
        <label for="date">Date:</label>
        <input type="date" class="form-control" id="date" name="date" value="<?php echo $date; ?>" required>
    </div>

    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" required>
    </div>

    <div class="form-group">
        <label for="capacity">Capacity:</label>
        <input type="number" class="form-control" id="capacity" name="capacity" value="<?php echo $capacity; ?>" required>
    </div>

    <div class="form-group">
        <label for="zip">Zip:</label>
        <input type="text" class="form-control" id="zip" name="zip" value="<?php echo $zip; ?>" required>
    </div>

    <div class="form-group">
        <label for="house">House:</label>
        <input type="text" class="form-control" id="house" name="house" value="<?php echo $house_no; ?>" required>
    </div>

    <div class="form-group">
        <label for="road_no">Road No.:</label>
        <input type="text" class="form-control" id="road_no" name="road_no" value="<?php echo $road_no; ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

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
