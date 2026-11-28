<?php
session_start();
$fixedsum = $_GET['fixedprice'];
if ($fixedsum < 1) {
   $fixedsum = 1;
}
include_once('db.php');
$i = 0;
$sum = 0;
foreach ($_SESSION["cart_array"] as $each_item) {

   $code = $each_item['code'];
   $description = $each_item['description'];
   $quantity = $each_item['quantity'];
   $price = $each_item['price'];
   $totalprice = $each_item['price'] * $each_item['quantity'];
   $sum = $totalprice + $sum;
   $i++;
}
if ($_SESSION['radio'] == '1') {
   $sum = $sum * 1.24;
   $sum = $fixedsum;
} else {
   $sum = $sum;
   $sum = $fixedsum;
   //$sum =intval($sum); 
   $sum = number_format((float)$sum, 2, '.', '');
};
$date = date("d/m/Y");
$datet = date("Y-m-d H:i:s");
$userid = $_SESSION['userid'];
$clientid = $_SESSION['clientid'];

if ($_SESSION['clientid']) {
   $sql = $conn->query("UPDATE  `erp`.`clients` SET  `total` =  total + '$sum' WHERE  `clients`.`id` ='$clientid';");
}


//mysql create a new order id and point the sales items   
$sql = $conn->query("INSERT INTO `Orders`( `user_id`, `date`, `total`, `datetime`) VALUES ('$userid','$date','$sum','$datet')");

foreach ($conn->query("SELECT id,user_id FROM Orders WHERE user_id='$userid' ") as $row) {
   $orderid = $row['id'];
}
if ($_SESSION['clientid']) {
   $conn->query("INSERT INTO `erp`.`clientsorders` ( `clientid`, `orderid`) VALUES ('$clientid', '$orderid'); ");
}
$i = 0;
foreach ($_SESSION["cart_array"] as $each_item) {
   //   while(list($key,$value)=each($each_item)){
   //      }        
   $item_id = $each_item['item_id'];
   $code = $each_item['code'];
   $description = $each_item['description'];
   $quantity = $each_item['quantity'];
   $price = $each_item['price'];
   $totalprice = $each_item['price'] * $each_item['quantity'];
   if ($_SESSION['radio'] == '1') {
      $total = $totalprice * 1.24;
   } else {
      $total = $totalprice;
   };
   $i++;

   $sql2 = $conn->query("UPDATE `erp`.`stock` SET `unit` = unit - '$quantity' WHERE `stock`.`code` = '$code';");
   $sql = $conn->query("INSERT INTO `Sales`( `item_id`, `unit`, `price`, `total`, `order_id`) VALUES ('$code','$quantity','$price','$total','$orderid')");
}

unset($_SESSION["cart_array"]);



unset($_SESSION["clientid"]);
unset($_SESSION['name']);
unset($_SESSION['clienttotal']);
unset($_SESSION['name']);
unset($_SESSION['clientname']);
unset($_SESSION['clientlink']);


header('Location:index.php');
















