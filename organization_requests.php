<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="description" content="About the site"/>
    <meta name="author" content="Author name"/>
    <title>Organization Requests</title>
  
    <!-- core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/font-awesome.min.css" rel="stylesheet"/>
    <link href="css/animate.min.css" rel="stylesheet"/>
    <link href="css/main1.css" rel="stylesheet"/> 
</head>

<body> 
  <!-- Menubar Section -->
  <section id="header">
    <div class="row">  
      <div class="col-md-2" style="font-size: 30px;color:#F2674A;"> Unity Wave </div> 
	  <div class="col-md-10" style="text-align: right">  		
        <a href="index.php">Home</a> 
		<a href="admin_dashboard.php"style="margin-left: 20px;">Admin</a>
      </div>
    </div>
  </section>
  
  <!-- Organization Request List Section -->
  <section id="section1">
    <h1> Organization Request List </h1>
    <div class="title">Organization Request List</div>
    <div style="margin-left:10%; margin-right:10%; margin-top:50px; margin-bottom:50px;text-align:center;background:#66b3ff;">
      <div class="row" style="padding:5px;"> 
        <div class="col-md-2">Organization ID</div>
        <div class="col-md-2">Name</div>
        <div class="col-md-2">Email</div>
        <div class="col-md-3">Phone</div>
        
        <div class="col-md-2">Actions</div> 
        
      </div>
      
      
	  <?php 
      
	  require_once("DBconnect.php"); 
      $sql = "SELECT * FROM organization WHERE Status <> 'Approved'"; 
      $result = mysqli_query($conn, $sql);
      if(mysqli_num_rows($result) > 0){
        
        while($row = mysqli_fetch_assoc($result)){
      ?>
      <div class="row" style="padding:5px;"> 
        <div class="col-md-2"><?php echo $row['Org_id']; ?></div>
        <div class="col-md-2"><?php echo $row['Name']; ?></div>
        <div class="col-md-2"><?php echo $row['Email']; ?></div>
        <div class="col-md-3"><?php echo $row['Phone_no']; ?></div>
        
        <div class="col-md-2">
          <?php 
            if ($row['Status'] == 'Approved') {
              echo 'Approved';
            } else {
          ?>
          <form method="post" action="org_process_request.php">
            <input type="hidden" name="Org_id" value="<?php echo $row['Org_id']; ?>">
            <button type="submit" name="approve" class="btn btn-success">Approve</button>
            <button type="submit" name="reject" class="btn btn-danger">Reject</button>
          </form>
          <?php } ?>
        </div>
      </div>
      <?php 
        }
      }
      ?>
    </div>
  </section>

  <section id="footer"> 
   
  </section>

  
  <script src="js/jquery.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/jquery.isotope.min.js"></script>
  <script src="js/wow.min.js"></script>
</body> 
</html>