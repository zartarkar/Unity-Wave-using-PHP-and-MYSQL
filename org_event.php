<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="About the site"/>
    <meta name="author" content="Author name"/>
    <title>EVENT LIST</title>
    
    <!-- core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <link href="css/animate.min.css" rel="stylesheet"/>
    
</head>
     <style>
	  
    body {
        background-image: url('https://static.vecteezy.com/system/resources/previews/001/227/242/non_2x/client-shaking-hands-with-car-salesman-free-photo.jpg?fbclid=IwAR2eQXU6QMF0pg-DOpYwhNcbFFVUd_YU4lnyGsPgs-VTSAXBwv2EIcSoSEw'); /* Change 'your_background_image.jpg' to the path of your background image */
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }
	   </style>
<body> 
    <!-- following section is used for creating the menubar in the webpage -->
     <section id="header">
        <div class="row">  
            <div class="col-md-2" style="font-size: 30px;color:#F2674A;">Unity Wave</div>
            <div class="col-md-10" style="text-align: right"> 
                <a href="index.php">Home</a> 
                <a href="org_delete.php" style="margin-left: 20px;">Delete</a> 
       
            </div>
        </div>
    </section>
    
    <section id="section1">
        <div class="title">All Event List</div>
        <div style="margin-left:10%; margin-right:10%; margin-top:50px; margin-bottom:50px;text-align:center;background:#66b3ff;">
            <div class="row" style="padding:5px;"> 
                <div class="col-md-3">Event ID</div>
                <div class="col-md-3">Event Name</div>
                <div class="col-md-3">Date</div>
                <div class="col-md-3">Zip</div>
                <div class="col-md-3">House</div>
                <div class="col-md-3">Road</div>
                <div class="col-md-3">Capacity</div>
            </div>
            
            <!-- PHP code to fetch and display event data -->
            <?php 
            require_once("DBconnect.php");
            $sql = "SELECT * FROM event";
            $result = mysqli_query($conn, $sql);
            if(mysqli_num_rows($result) > 0){
                // Loop through each row of the event table
                while($row = mysqli_fetch_assoc($result)){
            ?>
            <div class="row" style="padding:5px;"> 
                <div class="col-md-3"><?php echo $row['event_id']; ?></div>
                <div class="col-md-3"><?php echo $row['name']; ?></div>
                <div class="col-md-3"><?php echo $row['Date']; ?></div>
                <div class="col-md-3"><?php echo $row['zip']; ?></div>
                <div class="col-md-3"><?php echo $row['house_no']; ?></div>
                <div class="col-md-3"><?php echo $row['road_no']; ?></div>
                <div class="col-md-3"><?php echo $row['capacity']; ?></div>
            </div>
            <?php 
                }                   
            }
            ?>
        </div>
        
        <!-- Form to update the event attribute in the organization table -->
        <div class="title">Update Organization Event</div>
        <form action="update_org_event.php" method="post">
            Email: <input type="text" name="email"> <br/> <br/>
            Event ID: <input type="number" name="event_id"> <br/> <br/>
			
			
            <input type="submit" value="Update Event">
        </form>
    </section>

    <!-- Footer -->
    <section id="footer"> 
    
    </section>
    
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.isotope.min.js"></script>
    <script src="js/wow.min.js"></script>
</body> 
</html>
