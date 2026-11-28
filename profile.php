<?php
session_start();
include_once('lock.php');
$user_id = $_SESSION['userid'];
include_once('db.php');
$sql = "SELECT count(id) FROM Orders"; 
$result = $conn->prepare($sql); 
$result->execute(); 
$rec_count = $result->fetchColumn(); 
$rec_limit = 5;
if( isset($_GET['page'] ) )
{  $page = $_GET['page'] + 1;
   $offset = $rec_limit * $page ;
}else{
   $page = 0;
   $offset = 0;
}
$left_rec = $rec_count - ($page * $rec_limit);
$sql3 = "SELECT *  FROM Orders ORDER BY id DESC LIMIT ".$offset.",".$rec_limit."   ";
foreach($conn->query($sql3) as $row){
        $ticket_id = $row['id'];
	$user = $row['user_id'];
	$total = $row['total'];
	$date = $row['datetime'];
	$totaldate=$totaldate+$total;


if ($user_id == 1 ){
$totalsales20 = 0 ;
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
$today = date("d/m/Y", time());
 $totaltoday = 0 ;
	foreach($conn->query("SELECT * FROM `Orders` WHERE `date` LIKE  '".$today."'") as $row){
	$totaltoday += $row['total'];
	$user_id += $row['user_id'];
	}

}else{
$totalsales20 = 0 ;
}
if ($user == 4){
$username = "nikos" ;
$totalsales20 = 0 ;
}
if ($user == 2){
$username = "themis" ;
$totalsales20 = 0 ;
}
if ($user == 1){
$username = "petros" ;
 
}


	$sales .='<div class="panel"> <a href="profile.php?id='.$ticket_id.'&page='.$_GET['page'].'">id: '.$ticket_id.' Σύνολο: <b>'.$total.'&euro;</b> Ημ/νία:<b> '.$date.'</b>  | user: <b>['.$username.']</b></a></div>';	
	}	
	?>
	<?php
        $order_is=$_GET['id'];
	foreach($conn->query("SELECT * FROM Sales WHERE order_id='".$order_is."'   ") as $row){
        $item_id = $row['item_id'];
	$units = $row['unit'];
	$pricesold = $row['price'];
	$total = $row['total'];
	$sale_details .='<form action="" method="post">';
	$sale_details .='<input type="hidden" name="order_id" value="'.$order_is.'" />';
	$sale_details .='<div class="row panel"> <div class="small-3 columns">Item id:<input type="text" name="sales_id" value="'.$item_id.' " /></div><div class="small-3 columns">Μονάδες:<input  type="text" name="sales_unit" value=" '.$units.'" /></div><div class="small-3 columns">Τιμ. Μονάδας:<input name="sales_price" type="text" value=" '.$pricesold.' "/></div><div class="small-3 columns">Τιμή Πώλησης:<input name="sales_total" type="text" value=" '.$total.' "/></div></div>';
	
	
					foreach($conn->query("SELECT * FROM Items2 WHERE  code='".$item_id."'   ") as $rowitem){
       					$code = $rowitem['code'];
					$description = $rowitem['description'];					
					$sale_details .='<div class="row alert-box success radius"> <div class="large-6 columns">Κωδικός: '.$code.' | Περιγραφή: '.$description.'</div>';
					$sale_details .='<div class="large-3 columns"></div><div class="large-3 columns"><a class="button" href="print.php?orderid='.$order_is.'">RePrint</a></div></div></form>';	
	                        }
	}	
?>
<?php
if (isset($_POST['order_id'])){
	$order_id = $_POST['order_id'];
	$sales_id = $_POST['sales_id'];
	$sales_unit = $_POST['sales_unit']*-1;
	$sales_price= $_POST['sales_price']*-1;
	$sales_total = $_POST['sales_total']*-1;
	$insert_back= $conn->query("INSERT INTO `Sales`(`item_id`, `unit`, `price`, `total`, `order_id`) VALUES ('$sales_id','$sales_unit','$sales_price','$sales_total','$order_id')");
	 $sql2= $conn->query("UPDATE `erp`.`stock` SET `unit` = unit - '$sales_unit' WHERE `stock`.`code` = '$item_id';");  
	$message='<div data-alert class="alert-box success radius">
  Το προϊόν επανεφέρθηκε στην αποθηκη και το ποσό αφαιρεθηκε από τον τζίρο σας, με επιτυχια!
  <a href="#" class="close">&times;</a>
</div>';
}

if( $page > 0 )
{ $last = $page - 2;
   $pagin1 = "<a href=\"$_PHP_SELF?page=$last\">Νεοτερο 5</a> |";
   $pagin2 = "<a href=\"$_PHP_SELF?page=$page\">Παλαιόταιρο 5</a>";
}
else if( $page == 0 )
{
   $pagin2 = "<a href=\"$_PHP_SELF?page=$page\">Παλαιότερο</a>";
}
else if( $left_rec < $rec_limit )
{
   $last = $page - 2;
   $pagin1 =  "<a href=\"$_PHP_SELF?page=$last\">Νεότερο 5</a>";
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
    <style>
      #saled:hover{opacity:0.9}
#saled{opacity:0.1}
    </style>
   
  </head>
  
  
  
  
  <body>  
 <div class="row panel">
<img class="right" style="max-width:100px" src="<?php echo $_SESSION['username']?>.jpg " />
  <ul class="inline-list"><li></li><li class="button"><?php echo date("d/m/Y H:m:s");  ?></li><li>User:</li><li> <a   class="button" href="/erp/"><?php echo $_SESSION['username'];  ?></a></li><li> <a  class="button" href="agores.php">ADD Stock</a></li><li><a class="button" href="logout.php">logout</a></li></ul>
    	
  </div>                            
   <div class="row">
  <?php echo $message ; ?>

   <div class="small-5 column"> 
  <div class="row">
<div><?php
echo $pagin1.$pagin2 ;
?></div>
  <?php echo $sales; ?>
 
  </div>
  </div>
 <div class="small-7 column"> 
 <div class="row"> 
  <?php echo $sale_details; ?>
  </div>
  </div>
  </div>
  
  
<div class="panel">
2014. Erp Dakoutros.gr
<a id="saled" href="#"><?php echo $totalsales20 ; ?></a>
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
