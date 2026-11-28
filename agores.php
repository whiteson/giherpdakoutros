<?php
session_start();
include_once('lock.php');
$code = $_GET['code'];
$sum = 0;
$orderquantity = 0 ;
include_once('db.php');
if($code){
foreach($conn->query("SELECT * FROM Items2 WHERE code='".$code."'   ") as $row){
        $product_id = $row['id'];
	$product_code = $row['code'];
	$product_price = $row['price1'];
	$product_description = $row['description'];	
	}
}

//GET THE STOCK
if($code){
foreach($conn->query("SELECT * FROM stock WHERE code='".$code."'   ") as $row){
        $basestock = $row['unit'];
	}
}
//End of Stock

if($code){
foreach($conn->query("SELECT * FROM minorder WHERE code='".$code."'   ") as $row){
        $orderquantity = $row['orderquantity'];

	}
}

if($code){
foreach($conn->query("SELECT * FROM agores WHERE code='".$code."'   ") as $row){
        $registrations .= $row[0].''.$row[1].'--'.$row[2].'--'.$row[3].'<br />' ;

	}
}

if($_POST['stockquantity']){
 $date=date("d/m/Y");
         $datet=date("Y-m-d H:i:s");
   $stockquantity = $_POST['stockquantity'];
      $stockcode = $_POST['stockcode'];
     $sql = "INSERT INTO `erp`.`agores` ( `code`, `date`, `units`) VALUES ( '$stockcode', '$datet', '$stockquantity');";
    $conn->query($sql);
 $sql2= $conn->query("UPDATE `erp`.`stock` SET `unit` = unit + '$stockquantity' WHERE `stock`.`code` = '$stockcode';");  

}

if($_POST['orderquantity']){
 $stockcode = $_POST['stockcode'];
$orderquantity = $_POST['orderquantity'];
     $sql = "INSERT INTO  `erp`.`minorder` (`code` ,`orderquantity`)VALUES ('$stockcode',  $orderquantity);";
    $conn->query($sql);

}

?>
<?php
if($basestock < $orderquantity ){
$ordermessage = '<h3>You have to order this product</h3>';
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
 
 
   <div class="large-6 columns"></div>
   <div class="large-6 columns"></div>
	
</div>
 
  <div class="row panel">
  	<div class="large-7 columns">
 <div class="small-12 column panel">
 			
		<input type="text" id="search" autocomplete="off" placeholder="Περιγράψτε Εδώ το Προϊόν" value="<?php echo $product_description; ?>">

		<!-- Show Results -->
			<h6 id="results-text">Showing results for: <b id="search-string">Array</b></h6>
		<ul id="results"></ul>

<?php echo "Συνολο - Αγορών: ".$agores_units ; ?>

<?php echo $ordermessage ; ?>
<?php echo $registrations ; ?>
    
</div>
 </div>
  	<div class="large-5 columns">
  	 <form id="" method="post" action="agores.php">
		<table>
			<thead>
				<tr>
				   <td>Order at</td> <td>Ποσότητα</td> <td>Stock:<?php echo $basestock ; ?></td>
				</tr>
			</thead>
			
			<tr>
				<td><input type="text" name="orderquantity" value="<?php echo $orderquantity ; ?>"  /> </td>
				<td><input type="text" name="stockquantity"  /> </td>
  		 		 
  				  <td><input type="submit" name="pbutton" class="button" value="Add Stock" /></td>
  		  	</tr>
		</table>	
<table>
   	   <thead>
		<tr>
  		   <td>Κωδικός</td><td>Περιγραφή</td>
  		</tr>  				
  		</thead>
  		  <input type="hidden" name="id" value="<?php echo $product_id; ?>" />
  		  <td> <input type="text"   name="stockcode" value="<?php echo $product_code; ?>" /></td>
  		
  		  <td> <?php echo $product_description; ?></td>
  		</tr>
		</table>	
				
	   </form>
</div>
  	</div>
<div class="panel">
2014. Erp Dakoutros.gr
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
