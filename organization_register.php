<html lang="en">
  <head>
    
	  <style>
	  
    body {
        background-image: url('https://static.vecteezy.com/system/resources/previews/001/227/242/non_2x/client-shaking-hands-with-car-salesman-free-photo.jpg?fbclid=IwAR2eQXU6QMF0pg-DOpYwhNcbFFVUd_YU4lnyGsPgs-VTSAXBwv2EIcSoSEw'); /* Change 'your_background_image.jpg' to the path of your background image */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
        /* Adjust the width of input fields */
        input[type="text"],
        input[type="password"],
        input[type="number"] {
            width: 100%; /* Set input width to 100% */
			padding: 12px 8px;
            margin: 8px 0;
            box-sizing: border-box;
            border-radius: 15px;
        }

        /* Change color of labels */
        label {
            color: #A52A2A; /* Change to your desired color */
        }
		.title {
            font-weight: bold;
			text-align: center;
			font-size: 24px;
        }
		
      </style>
  </head>

  <body> 
    <!-- following section is used for creating the menubar in the webpage -->
	<section id="header">
		<div class="row">  
			<div class="col-md-2" style="font-size: 30px;color:#F2674A;"> UNITY WAVE </div>
			<div class="col-md-10" style="text-align: right"> 
				<a href="org_index.php"> Home </a> 
				<a href="organization_login.php" style="margin-left: 20px;"> Sign In </a> 
			
			</div>
		</div>
	</section>
	
	<section id = "section1">
		<div class="title"> ADD YOUR ORGANIZATION </div>
		
		<form action="insert_organization.php" class="form_design" method="post">
			<label for="name">Name of Organization:</label> <input type="text" name="name" id="name"> <br/> <br/>
			<label for="noofpeople">Number of People:</label> <input type="number" name="noofpeople" id="noofpeople"> <br/>  <br/>
			<label for="zip">Zip:</label> <input type="number" name="zip" id="zip"> <br/> <br/>
			<label for="houseno">House Number:</label> <input type="number" name="houseno" id="houseno"> <br/> <br/>
			<label for="roadno">Road Number:</label> <input type="number" name="roadno" id="roadno"> <br/> <br/>
			<label for="phn">Phone Number:</label> <input type="text" name="phn" id="phn"> <br/> <br/>
			<label for="email">Email:</label> <input type="text" name="email" id="email"> <br/> <br/>
			<label for="pass">Password:</label> <input type="password" name="pass" id="pass"> <br/> <br/>
        
            <input type="submit" value="Request for Register">
    
            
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