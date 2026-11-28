<?php
session_start();
include_once('db.php');
$isfpa=$_GET['radio'];
$_SESSION['radio']=$isfpa;
$isfpa='1';
$cartOutput= "";
if(!isset($_SESSION["cart_array"]) || count($_SESSION["cart_array"])<1){
  $cartOutput="<h2>Your Shopping Cart Is Empty</h2>";
  header("Location:index.php");
  }else{
  $i=0;
  foreach($_SESSION["cart_array"] as $each_item){   
     while(list($key,$value)=each($each_item)){
        }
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
        $carttotal= $totalprice + $carttotal;
        if($isfpa=='1'){
        
        	$sum=$carttotal;
        	$sumfpa = $carttotal*0.24 ;
        	 $sum=$carttotal+$sumfpa;
        
        }else{
       // $sum=$carttotal*1.23 ;
        $sum=$carttotal;
	$sum = number_format((float)$sum, 2 ,'.','');
        $sumfpa=0;
        
       
        $i++;}
         }
  }
?>
<?php include_once('header.php'); ?>
<div class="row panel">
<h3 style="display:block;width:80%;margin:auto auto"><b>ΤΙΜΟΛΟΓΙΟ</b></h3>
U:<?php echo $_SESSION['username'] ;?>|Date:<?php echo date("d-m-Y  H:i:s"); ?>
<h2 class="disnone"> Πληρωμή</h2>

<div class="large-7 columns">
<a href="index.php" class="disnone">Προσθήκη και άλλων Προϊόντων</a>
<table>
  <tr>
    <td class="erwidth">Κωδικός</td><td>Περ</td><td>Ποσ.</td><td>Τιμή Μονς</td><td> Τιμή </td><td class="disnone">Ακύρωση</td>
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
 
 <a class="button large disnone" onclick="window.print()" href="payed_timologio.php">_____Πληρωμή_____</a>
 <h6>Σημειώσεις:</h6>
<textarea name="minima" ></textarea>
</div>

 </div>
 



 
 
<?php include_once('footer.php'); ?>
