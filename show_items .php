<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Updated Items List</title>
</head>
<body>
    <h2>List of Items</h2>
    <?php
    require_once("dbconnect.php");
    $sql = "SELECT * FROM items";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            echo "<div>";
            echo "Item ID: " . $row['item_ID'] . "<br>";
            echo "Catagory: " . $row['item_type'] . "<br>";
            echo "Quantity: " . $row['quantity'] . "<br>";
            echo "Status: " . $row['Status'] . "<br>";
            echo "</div>";
        }
    } else {
        echo "No items available.";
    }

    mysqli_close($conn);
    ?>

    <!-- Add Item Button -->
    <a href="add_item.php">Add Item</a>
</body>
</html>
