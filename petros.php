<?php
session_start();
include_once('lock.php');
$user_id = $_SESSION['userid'];
include_once('db.php');
$today = $_GET['date'];
$totaltoday = 0 ;
$totalsales20 = 0 ;
$totalmonth = 0 ;
$username = "petros" ;
foreach($conn->query("SELECT * FROM Sales ") as $row){
	$unitsc = $row['unit'];
	$pricesoldc = $row['price'];
	$totalc = $row['total'];
	$var1 = $unitsc*$pricesoldc ;

	if($totalc==$var1){
		$totalsales20 += $totalc ;  
		  }
}
//per day 
	foreach($conn->query("SELECT * FROM `Orders` WHERE `date` LIKE  '".$today."'") as $row){
	$totaltoday += $row['total'];
	$ordersids[] = $row['id'] ;
	$startordersids = $ordersids[0] ;
	$lastordersids = end($ordersids) ;
	}

//perday %20
$perday20 = 0 ;
$totalc =0 ;
$totalc2 = 0 ;
for($i = $startordersids ; $i<$lastordersids ; $i++){
	foreach($conn->query("SELECT * FROM Sales WHERE order_id = '$i'  ") as $row){
	$unitsc = $row['unit'];
	$pricesoldc = $row['price'];
	$totalc = $row['total'];
	$totalc2 += $totalc ; 
	$var1 = $unitsc*$pricesoldc ;
	if($totalc==$var1){
		$perday20 += $totalc ;  
		  }
	}

}
//month  
$today = substr($today, 2);
$today = "%".$today ;
	 foreach($conn->query("SELECT * FROM `Orders` WHERE `date` LIKE  '".$today."'") as $row){
	$totalmonth += $row['total'];
	}
	$sales .='<div class="panel"> <a href="profile.php?id='.$ticket_id.'&page='.$_GET['page'].'">id: '.$ticket_id.' Σύνολο: <b>'.$total.'&euro;</b> Ημ/νία:<b> '.$date.'</b>  | user: <b>['.$username.']</b></a></div>';	
	

	
	?>
 
	
<!doctype html>
<html class="no-js" lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ErP - Dakoutros</title>
    <link rel="stylesheet" href="css/foundation.css" />
    <script src="js/vendor/modernizr.js"></script>
    <style>
      #saled:hover{opacity:0.9}
#saled{opacity:0.1}
    </style>
   
  </head>
  
  
  
  
  <body>  
 <div class="row panel">
<img class="right" style="max-width:100px" src="<?php echo $_SESSION['username']?>.jpg " />
  <ul class="inline-list"><li class="button"><?php echo date("d/m/Y H:m:s");  ?></li><li>User:</li><li> <a   class="button" href="../"><?php echo $_SESSION['username'];  ?></a></li><li> <a  class="button" href="agores.php">ADD Stock</a></li><li><a class="button" href="logout.php">logout</a></li></ul>
    	
  </div>                            
   <div class="row">
  <?php echo $message ; ?>
		<form method="get" action="">
			<input type="text" name ="date" placeholder = "15/04/2015" values="<?php echo $today ; ?>" />
			
			<input type="submit" value="submit" class="button" />
		</form> 

   <div class="small-4 column"> 
  <div class="row">
<div><?php
echo $pagin1.$pagin2 ;
?></div>
  <?php echo $sales; ?>
 
  </div>
  </div>
 <div class="small-7 column"> 
 <div class="row"> 

 
<span class="panel">Total day: <?php echo $totalc2 ;?></span>
<span class="panel">Total month: <?php echo $totalmonth ;?></span>
<span class="panel">Per/day 20: <?php echo $perday20 ;?></span>

  <?php echo $sale_details; ?>
  </div>
  </div>
  </div>
  
  
<div class="panel">
2014. Erp Dakoutros.gr
<a id="saled" href="#">$totalsales20::::<?php echo $totalsales20 ; ?></a>
<a id="saled" href="#"><?php echo   $totaltoday ; ?></a>
</div>




   <script src="js/vendor/jquery.js"></script>
    <script src="js/foundation.min.js"></script>
    <script>
      $(document).foundation();
    </script>
    
    



    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
	<!-- Load custom js -->
	<script type="text/javascript" src="custom.js"></script> 
    
    
    
</body>
</html>
