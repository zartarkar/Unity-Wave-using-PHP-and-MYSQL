<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Claim </title>
    <style>
        body {
             background-image: url('https://static.vecteezy.com/system/resources/previews/001/227/242/non_2x/client-shaking-hands-with-car-salesman-free-photo.jpg'); /* Replace 'your_image_url.jpg' with the URL of your desired image */
             background-size: cover; /* Cover the entire background with the image */
             background-position: center;
             font-family: Arial, sans-serif;
             text-align: center; /* Center align the content */
        }

        form {
            display: inline-block;
            font-family: Arial, sans-serif;
            text-align: center; 
            background: rgba(255, 255, 255, 0.7); /* Add background color with some transparency */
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
            <div class="col-md-2" style="font-size: 30px;color:#F2674A;">Unity Wave</div>
            <div class="col-md-10" style="text-align: right"> 
                <a href="index.php">Home</a> 
                <a href="org_delete.php" style="margin-left: 20px;">Delete</a> 
       
            </div>
        </div>
    </section>
    <h1>Welcome, Organization!</h1>
    <h2>Claim Items</h2>
    <form action="claim_item.php" method="post">
        <label for="item_type">Item Type:</label>
        <select name="item_type" id="item_type">
            <option value="Food">Food</option>
            <option value="Medicine">Medicine</option>
            <option value="Clothing">Clothing</option>
            <option value="Money">Money</option>
        </select><br><br>
        <label for="quantity">Quantity:</label>
        <input type="number" name="quantity" id="quantity" required min="0"><br><br>
        <input type="submit" name="donate" value="Claim">
    </form>

    <h2>Join an Event</h2>
    <form action="org_event.php" method="post">
        <input type="submit" name="event" value="Show Event List">
    </form>
</body>
</html>
