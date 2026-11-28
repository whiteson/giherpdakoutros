<?php
session_start();
include_once('db.php');
$sql = 'SELECT * from singular';
$i=0;
foreach($conn->query($sql) as $row){
//quantity is for singular upload
$quantity = $row['quantity'];
$code = $row['code'];
$sql2= $conn->query("UPDATE `erp`.`stock` SET `unit` = unit + '$quantity' WHERE `stock`.`code` = '$code';");
$i++;
}
echo "Restore ".$i." lines of singular rows"


?>

 
