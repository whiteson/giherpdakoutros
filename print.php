<?php
session_start();
include_once('lock.php');
$user_id = $_SESSION['userid'];
$order_id = $_GET['orderid'];
include_once('db.php');
foreach($conn->query("SELECT * FROM Orders WHERE id='".$order_id."'  LIMIT 1") as $row){
        $ticket_id = $row['id'];
	$user = $row['user_id'];
	$totalo = $row['total'];
	$date = $row['datetime'];
	$totaldate=$totaldate+$total;	
	}	
	foreach($conn->query("SELECT * FROM Sales WHERE order_id='".$order_id."'   ") as $row){
        $item_id = $row['item_id'];
	$units = $row['unit'];
	$pricesold = $row['price'];
	$totals = $row['total'];
	 foreach($conn->query("SELECT * FROM Items2 WHERE  code='".$item_id."'   ") as $rowitem){
       					$code = $rowitem['code'];
					$description = $rowitem['description'];	
        $cartOutput .="<tr>";
        $cartOutput .="<td>".$code."</td>";
        $cartOutput .='<td>'.$description.'</td>';        
        $cartOutput .="<td>".$units."</td>";
        $cartOutput .="<td>".$pricesold."&euro;</td>";
        $totalprice=$totals ;
        $cartOutput .="<td>" .$totalprice."&euro;</td>";
        $cartOutput .= "</tr>"; 
        $carttotal= $totalo;
         $sum=$carttotal;
	//$sum = number_format((float)$sum, 2 ,'.','');
	 	}
	                       
	}
        
        
        
  
?>
<?php include_once('header.php'); ?>
<div class="row panel">
<h4 style="text-align:center"><b>ΠΡΟΣΦΟΡΑ</b></h4>
U:<?php echo $_SESSION['username'] ;?>|Date:<?php echo date("d-m-Y  H:i:s"); ?>
<h2 class="disnone"> Πληρωμή</h2>

<div class="large-7 columns">
<a href="index.php" class="disnone">Προσθήκη και άλλων Προϊόντων</a>
<table>

  <tr>
    <th class="erwidth">Κωδ</th><th>Περ</th><th>Ποσ.</th><th>Τ. Μον.</th><th>Τιμή</th><th class="disnone">Ακύρωση</th>
    </tr>
    
<?php echo $cartOutput ; ?>
</table>
</div>
<div class="large-5 columns">
<ul>
 <li>Μερικο συνολο:<?php echo $carttotal ; ?>&euro;</li>
 <li>φπα :<?php echo $sumfpa ; ?>&euro;</li>
 <li><b class="fontbig">Συνολο:<?php echo $sum ; ?>&euro;</b></li>
 </ul>
 
 <a class="button large disnone" onclick="window.print()" href="profile.php">_____Εκτύπωση_____</a>
 
</div>

 </div>
 



 
 
<?php include_once('footer.php'); ?>
