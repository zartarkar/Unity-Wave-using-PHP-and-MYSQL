<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Page</title>
    <style>
        body {
            background-color: #ADD8E6;
            background-size: cover;
            background-position: center;
            font-family: Arial, sans-serif;
            text-align: center;
        }

        form {
            display: inline-block;
            font-family: Arial, sans-serif;
            text-align: center; 
            background: rgba(255, 255, 255, 0.7); 
            padding: 20px;
            border-radius: 10px;
            margin: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
        }

        select,
        input[type="number"],
        input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        input[type="submit"][name="donate"] {
            background-color: #000080; 
            color: white; /* White text color */
        }
    </style>
</head>
<body>
    <section id="header">
        <div class="row">  
            <div class="col-md-2" style="font-size: 30px;color:#F2674A;"> UNITY WAVE </div>
            <div class="col-md-10" style="text-align: right"> 
                <a href="index.php"> Home </a> 
                <a href="donor_logout.php" style="margin-left: 20px;"> logout</a> 
            </div>
        </div>
    </section>
    <h1>Welcome, Donor!</h1>
    <h2>Donate Items</h2>
    <form action="insert_item.php" method="post">
        <label for="item_type">Item Type:</label>
        <select name="item_type" id="item_type">
             <?php
            require_once('DBconnect.php');
            $sql = "SELECT DISTINCT item_type FROM items";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row['item_type'] . "'>" . $row['item_type'] . "</option>";
            }
             if (isset($_GET['success'])) {
               echo "<p>Your registration is being approved.</p>";
             }
            mysqli_close($conn);
			?>
        </select><br><br>
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required min="0"><br><br>
        <input type="submit" name="donate" value="Donate">
    </form>
	

    <h2>DELETE ACCOUNT</h2>
    <form action="remove_donor.php" method="post">
        <input type="submit" name="event" value="DELETE">
    </form>
</body>
</html>
