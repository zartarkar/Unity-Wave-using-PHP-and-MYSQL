<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Donor Profile"/>
    <meta name="author" content="Author name"/>
    <title>Donor Profile</title>
    
    <!-- core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <link href="css/animate.min.css" rel="stylesheet"/>
    <link href="css/main1.css" rel="stylesheet"/> 
   
</head>

<body> 
    <!-- following section is used for creating the menubar in the webpage -->
    <section id="header">
        <div class="row">  
            <div class="col-md-2" style="font-size: 30px;color:#F2674A;"> UNITY WAVE </div>
            <div class="col-md-10" style="text-align: right"> 
                <a href="index.php"> Home </a> 
                <a href="donor_register.php" style="margin-left: 20px;"> Register </a> 
            </div>
        </div>
    </section>
    
    <section id="section1">
        <div class="title"> Donor Profile </div>
        
        <?php
        session_start();
        if(isset($_SESSION['donor_id'])) {
            require_once "Dbconnect.php"; 
            $donor_id = $_SESSION['donor_id'];

            $sql = "SELECT name FROM donors WHERE id = ?"
            if ($result->num_rows > 0) {         
                $row = $result->fetch_assoc();
                $donor_name = $row['name'];
                echo "<h1>Welcome, $donor_name!</h1>";
            } else {
                echo "Error fetching donor's name.";
            }
        } else {
            header("Location: donor_login.php");
            exit();
        }
        ?>
    </section>
</body>
</html>
