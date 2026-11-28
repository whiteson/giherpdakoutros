<?php
session_start();
include_once('db.php');
$isfpa=$_GET['radio'];
$_SESSION['radio']=$isfpa;
$cartOutput= "";

if(!isset($_SESSION["cart_array"]) || count($_SESSION["cart_array"])<1){
  $cartOutput="<h2>Your Shopping Cart Is Empty</h2>";
  header("Location:index.php");
  }else{
  $i=0;

  foreach($_SESSION["cart_array"] as $each_item){   
    //  while(list($key,$value)=each($each_item)){
    //     }
        $cartOutput .="<tr>";
       // $cartOutput .="<td>".$each_item['item_id']."</td>";
        $cartOutput .="<td>".$each_item['code']."</td>";
        $cartOutput .='<td>'.$each_item['description'].'</td>';        
        $cartOutput .="<td>".$each_item['quantity']."</td>";
        $cartOutput .="<td>".$each_item['price']."&euro;</td>";
        $totalprice=$each_item['price']*$each_item['quantity'] ;
        $cartOutput .="<td>" .$totalprice."&euro;</td>";
        $cartOutput .='<td class="disnone"><a href="delete.php?i='.$i.'" >Διαγραφή</a></td>';
        $cartOutput .= "</tr>";
	$i++;
       // $cartOutput .= '<table><tr><td>'.$each_item['description'].'</td></tr></table>';
        $carttotal= $totalprice + $carttotal;
        if($isfpa=='1'){
        
        	$sum=$carttotal;
        	$sumfpa = $carttotal*0.24 ;
        	 $sum=$carttotal+$sumfpa;
	$sum = number_format((float)$sum, 2 ,'.','');
        
        }else{
       // $sum=$carttotal*1.23 ;
        $sum=$carttotal;
	$sum = number_format((float)$sum, 2 ,'.','');
        $sumfpa=0;
        
       
        }
         }
  }
?>
<?php
foreach($conn->query("SELECT * FROM Orders    ") as $row){            
            $orderid=$row['id'];
 
            }  
$orderid += 1 ;
 

?>
<!doctype html>
<html class="no-js" lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ErP - Dakoutros</title>
    <link rel="stylesheet" href="css/foundation.css" />
   <link rel="stylesheet" href="print.css" type="text/css" media="print" />
    <script src="js/vendor/modernizr.js"></script>
<script>
 function check() {
	document.getElementById('helen').innerHTML = 'ΕΛΕΝΗ' ;
	 	
}
</script>

  </head>
  <body>
 <div class="row panel disnone">
<img class="right" style="max-width:100px" src="<?php echo $_SESSION['username']?>.jpg " />
  <ul class="inline-list"><li><?php echo date("d/m/Y H:m:s");  ?></li><li>Όνομα Χρήστη:</li><li> <a href="profile.php"><?php echo $_SESSION['username'];  ?></a></li><li class="disnone"> <a href="logout.php">logout</a></li></ul>
    	
  </div>
<div class="row panel">
<h4 style="text-align:center"><b>ΠΡΟΣΦΟΡΑ</b></h4>

<h5 class="text-center" id="helen"></h5>
U:<?php echo $_SESSION['username'] ;?>|Date:<?php echo date("d-m-Y  H:i:s"); ?>
<b>Πελάτης: <?php echo $_SESSION['clientname'];?></b>
<h2 class="disnone"> Πληρωμή</h2>

<div class="large-7 columns">
<a href="index.php" class="disnone">Προσθήκη και άλλων Προϊόντων</a>
<table>
  <tr>
    <td class="erwidth">Κωδ.</td><td>Περ.</td><td>Ποσ.</td><td>Τ. Μον.</td><td>Τιμή</td><td class="disnone">Ακύρωση</td>
    </tr>
    
<?php echo $cartOutput ; ?>
</table>
</div>
<div class="large-5 columns">
<ul>
<li class="disnone">Helen <input type="checkbox" name="helen" value="ΕΛΕΝΗ" onclick="check()" /></li>
 <li>Μερικο συνολο:<?php echo $carttotal ; ?>&euro;</li>
 <li>φπα :<?php echo $sumfpa ; ?>&euro;</li>
<form method="get" action="payed.php" >
 <li><ul class="inline-list"><li><b>Σύνολο:</b></li><li><input style="font-size:16px; width:100px" type="text" name="fixedprice" value="<?php echo $sum ; ?>" ></li><li>&euro;</li></ul> </li>
<li> A/α :<?php echo $orderid   ;   ?><li>
 </ul>
 
 <input type="submit"  class="button large disnone" onclick="window.print()" value="_____Πληρωμή_____">
 </form>
<h6>Σημειώσεις:</h6>
<textarea name="minima" ></textarea>
</div>

 </div>
 



 
 
<?php include_once('footer.php'); ?>
