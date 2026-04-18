<?php
require_once('Dbconnect.php');
if(isset($_POST['iid']) && isset($_POST['cat']) && isset($_POST['quan'])){
    $item_id = $_POST['iid'];
    $catagory = $_POST['cat'];
    $quantity = $_POST['quan'];
    $check_sql = "SELECT * FROM items WHERE item_id = '$item_id'";
    $check_result = mysqli_query($conn, $check_sql);

    if(mysqli_num_rows($check_result) > 0) {
        $update_sql = "UPDATE items SET quantity = quantity + '$quantity' WHERE item_id = '$item_id' AND item_type = '$catagory'";
        $update_result = mysqli_query($conn, $update_sql);

        if($update_result) {
            echo "Item updated successfully.";
			 header("Location: admin_dashboard.php");
        } else {
            echo "<p style='color:red;'>Failed to update item.</p>";
			header("Location: admin_dashboard.php");

        }
    } else {
        $insert_sql = "INSERT INTO items (item_id, item_type, quantity, status) VALUES ('$item_id', '$catagory', '$quantity', 'Available')";
        $insert_result = mysqli_query($conn, $insert_sql);

        if($insert_result) {
            echo "Item added successfully.";
			header("Location: admin_dashboard.php");
        } else {
            echo "<p style='color:red;'>Failed to update item.</p>";
			header("Location: admin_dashboard.php");
        }
    }
} else {
    echo "All fields are required.";
}

mysqli_close($conn);
?>
