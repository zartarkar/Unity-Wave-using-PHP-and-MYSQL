<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="About the site"/>
    <meta name="author" content="Author name"/>
    <title>DONOR REGISTER</title>

    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <link href="css/main.css" rel="stylesheet"/>

    <style>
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
            max-width: 400px; 
            margin: 20px auto;
            padding: 20px;
            background-color: #fff; 
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
        form label {
            color: #000; 
            display: block;
            text-align: center; 
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"] {
            width: calc(100% - 40px); 
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

    </style>
</head>
<body> 
    <h1>Donor Registration</h1>
	 <section id="header">
        <div class="row">  
            <div class="col-md-2" style="font-size: 30px;color:#F2674A;"> UNITY WAVE </div>
            <div class="col-md-10" style="text-align: right"> 
                <a href="index.php"> Home </a> 
                <a href="donor_register.php" style="margin-left: 20px;"> Register </a> 
            </div>
        </div>
    
    <?php 
    if (isset($_GET['success'])) {
        echo "<p>Your registration is being approved.</p>";
    }
    ?>

    <div class="container"> 
        <form action="insert_donor.php" method="post">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required><br>
            <label for="nid">National ID:</label>
            <input type="text" name="nid" id="nid" required><br>
            <label for="zip">Zip Code:</label>
            <input type="text" name="zip" id="zip" required><br>
            <label for="house_no">House Number:</label>
            <input type="text" name="house_no" id="house_no" required><br>
            <label for="road_no">Road Number:</label>
            <input type="text" name="road_no" id="road_no" required><br>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required><br>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required><br>
            <label for="phone">Phone:</label>
            <input type="tel" name="phone" id="phone" required><br>
            <input type="submit" name="register" value="Register">
        </form>
    </div>
</body> 
</html>
