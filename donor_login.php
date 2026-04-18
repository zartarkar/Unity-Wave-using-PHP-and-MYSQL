<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Donor Login"/>
    <meta name="author" content="Author name"/>
    <title>Donor Login</title>
    
    <!-- core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <link href="css/animate.min.css" rel="stylesheet"/>
    <link href="css/main1.css" rel="stylesheet"/> 
    <style>
        label {
            color: blue;
        }
    </style>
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
    
    <section id = "section1">
        <div class="title"> Donor Login </div>
        
        <?php
        require_once('Dbconnect.php');

        if(isset($_POST['email']) && isset($_POST['pass'])){
            $email = $_POST['email'];
            $password = $_POST['pass'];
            
            $sql = "SELECT * FROM donar WHERE email = '$email' AND password = '$password' AND status = 'Approved'";
            $result = mysqli_query($conn, $sql);
            
            if(mysqli_num_rows($result) != 0 ){
               
                header("Location: donar.php");
                
            }
            else{
                echo "<p style='color:red;'>Invalid email or password. Please provide correct information Or wait for approval.</p>";
            }
        }
        ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="form_design" method="post">
            <label>Email:</label> <input type="email" name="email"> <br/>
            <label>Password:</label> <input type="password" name="pass"> <br/> 
            <br/>
            <input type="submit" value="Login">
        </form>
    </section>

    
    <!----- Footer ----->
    <section id="footer"> 
    
    </section>
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/wow.min.js"></script>
</body> 
</html>
