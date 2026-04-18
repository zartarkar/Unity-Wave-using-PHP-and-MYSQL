
<?php
include_once('Dbconnect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_type = $_POST['item_type'];
    $quantity = $_POST['quantity'];
    $check_sql = "SELECT quantity FROM items WHERE item_type = '$item_type'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $current_quantity = $row['quantity'];

        if ($current_quantity >= $quantity && $quantity > 0) {
            $new_quantity = $current_quantity - $quantity;
            $sql = "UPDATE items SET quantity = $new_quantity WHERE item_type = '$item_type'";
            
            if ($conn->query($sql) === TRUE) {
                echo "Items claimed successfully.";
            } else {
                echo "Error updating record: " . $conn->error;
            }
        } else {
            echo "Insufficient quantity available or invalid quantity.";
        }
    } else {
        echo "Item type not found.";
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