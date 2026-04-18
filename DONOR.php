<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="Donor Page"/>
    <meta name="author" content="Author name"/>
    <title>Donor Page</title>
    
    <!-- core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <link href="css/animate.min.css" rel="stylesheet"/>
    <link href="css/main1.css" rel="stylesheet"/> 
    <style>
        /* Custom CSS for tab formatting */
        .tab {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            margin-right: 10px;
            font-weight: bold;
            text-align: center;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
        }

        .container {
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body> 
    <!-- following section is used for creating the menubar in the webpage -->
    <section id="header">
	    <h1> WELCOME TO DONOR HOME PAGE </h1>
        <div class="row">  
            <div class="col-md-2" style="font-size: 30px;color:#F2674A;"> UNITY WAVE </div>
            <div class="col-md-10" style="text-align: right"> 
                <a href="index.php"> Home </a> 
            </div>
        </div>
    </section>
    
    <section id = "section1">
        <div class="title"> Donor Page </div>
        
        <div class="container">
            <a href="donor_login.php" class="tab">Sign In</a>
            <a href="donor_register.php" class="tab">Register</a>
			
        </div>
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
