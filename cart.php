<?php
session_start();
if (isset($_POST['pid']) && isset($_POST['pprice'])){
	$pid= $_POST['pid'];
	$pcode= $_POST['pcode'];
	$pdescription= $_POST['pdescription'];
	$pquantity= $_POST['pquantity'];
	$pprice= $_POST['pprice'];
	$pprice = str_replace(",", ".", $pprice);
	$wasFound= false;
	$i=0;
	//if the cart session is not set or the cart is empty
	if(!isset($_SESSION["cart_array"])||count($_SESSION["cart_array"])<1){
	//=======
	  $_SESSION["cart_array"]=array(0=>array("item_id"=>$pid,"code"=>$pcode,"quantity"=>$pquantity,"price"=>$pprice,"description"=>$pdescription));
	}else{
	//========
	
	foreach ($_SESSION["cart_array"] as $each_item) { 
    		 $i++; 
 		
    		while (list($key, $value) = each($each_item)) { 
                if($key=="item_id" && $value==$pid){
                 array_splice($_SESSION["cart_array"],$i-1,1,array(array("item_id"=>$pid,"code"=>$pcode,"quantity"=>$each_item['quantity']+$pquantity,"price"=>$pprice,"description"=>$pdescription)));
                 $wasFound=true;
                 
                } 
         
             } 
            } 
	if($wasFound==false){
	array_push($_SESSION["cart_array"],array("item_id"=>$pid,"code"=>$pcode,"quantity"=>$pquantity,"price"=>$pprice,"description"=>$pdescription));
	
	}
	
   }

}

$canceled = $_GET['cart'];
if($canceled=="0"){
unset($_SESSION["cart_array"]);
$cartOutput=NULL;
header("Location:index.php");
}
 
header("Location:index.php");
?>
