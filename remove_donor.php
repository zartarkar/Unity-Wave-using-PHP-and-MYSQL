<html lang="en">
  <head>
      <meta charset="utf-8"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <meta name="description" content="About the site"/>
      <meta name="author" content="Author name"/>
      <title> DELETE </title>
	  <style>
        body {
             background-image: url('https://i.pinimg.com/564x/83/5e/58/835e58f1d93114de9f20910f12dbd8b1.jpg'); /* Replace 'your_image_url.jpg' with the URL of your desired image */
             background-size: cover; /* Cover the entire background with the image */
             background-position: center;
             font-family: Arial, sans-serif;
             text-align: center; /* Center align the content */
        }
		.title {
            font-weight: bold;
			text-align: center;
			font-size: 24px;
        }
        </style>
    
	
  </head>

  <body> 
	<section id="header">
		<div class="row">  
			<div class="col-md-2" style="font-size: 30px;color:#F2674A;"> UNITY WAVE </div>
			<div class="col-md-10" style="text-align: right"> 
				<a href="index.php"> Home </a> 

			
			</div>
		</div>
	</section>
	
	<section id = "section1">
		<div class="title"> Enter your Email and Password to delete </div> <br/> <br/>
		
		<form action="donor_deleting.php" class="form_design" method="post">
			Email: <input type="text" name="email"> <br/><br/> 
			Password: <input type="password" name="pass"> <br/> <br/>
			<input type="submit" value="Delete my account">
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

