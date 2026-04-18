<?php
session_start();

// Check if form is submitted
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
	// Database connection
	$servername = "localhost";
	$dbusername = "root"; // Changed variable name to avoid conflict
	$dbpassword = ""; // Changed variable name to avoid conflict
	$dbname = "unitywave";

	// Create connection
	$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

	// Check connection
	if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
	}

	
    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? AND pass = ?");
    $stmt->bind_param("ss", $username, $password);
    
    // Execute the statement
    $stmt->execute();
    
    // Get the result
    $result = $stmt->get_result();
    
    // Check if the user exists in the database
    if ($result->num_rows > 0) {
		// User found, set session variables
        $row = $result->fetch_assoc();
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = $row["username"];
        $_SESSION["admin_name"] = $row["name"];
        $_SESSION["admin_id"] = $row["id"];
		
        // Redirect to admin dashboard or any other page
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Invalid username or password";
    }
    
    // Close connection
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            background-color: #2C3E50; /* Set the background color */
            background-image: linear-gradient(135deg, #3498db, #2980b9); /* Add a gradient effect */
            background-size: 400% 400%; /* Set the size of the gradient */
            animation: gradient 10s ease infinite; /* Animate the gradient */
        }
        
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .container {
            background-color: rgba(255, 255, 255, 0.8); /* Set a semi-transparent white background */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3); /* Add a shadow effect */
        }
    </style>
    <!-- Add your custom CSS if needed -->
</head>
<body>

<div class="container">
    <h2>Admin Login</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</div>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<!-- Add your custom JavaScript if needed -->
</body>
</html>