<?php
include_once('Dbconnect.php'); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_type = $_POST['item_type'];
    $quantity = $_POST['quantity'];
    $sql = "UPDATE items SET quantity = quantity + $quantity WHERE item_type = '$item_type'";
    if ($conn->query($sql) === TRUE) {
        echo "Donation recorded successfully.";
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You!</title>
    <style>
        body {
            background-color: #ADD8E6;
            font-family: Arial, sans-serif;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Thank You!</h1>
    <?php
    if (isset($_GET['message'])) {
        $message = $_GET['message'];
        echo "<p>$message</p>";
    }
    ?>
</body>
</html>

