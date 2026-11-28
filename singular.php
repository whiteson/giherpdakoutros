<?php
session_start();
include_once('db.php');
$sql = "SELECT DISTINCT `date` FROM `singular` ";
foreach($conn->query($sql) as $row){
	$date.=$row['date'];
	$date.=" __ ";
	
}

?>
<!doctype html>
<html class="no-js" lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ErP - Dakoutros</title>
    <link rel="stylesheet" href="css/foundation.css" />
    <script src="js/vendor/modernizr.js"></script> 
  </head>
   
  <body>  
  <div class="row panel">
<img class="right" style="max-width:100px" src="<?php echo $_SESSION['username']?>.jpg " />
  <ul class="inline-list"><li><?php echo date("d/m/Y H:m:s");  ?></li><li>Όνομα Χρήστη:</li><li> <a href="profile.php"><?php echo $_SESSION['username'];  ?></a></li><li> <a href="logout.php">logout</a></li></ul>
    	
  </div>                            
<div class="row">
 <h2>Προσθήκη Πωλήσεων</h2>
  <form enctype="multipart/form-data" method="post" action="addsales.php">
   <div class="large-5 columns">
	<input name="file1" type="file" />
    </div>
    <div class="large-2 columns">
	<input type="submit" value="Upload It" />
   </div>
  </form>
	
</div>
 
  <div class="row panel">
   <?php
echo $date ;
?>
   
  	</div>

