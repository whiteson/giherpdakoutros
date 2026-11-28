<?php
include_once('db.php') ; 
if($_GET['name']){

$name = $_GET['name'] ;
$telephone = $_GET['telephone'] ;
$email = $_GET['email'] ;

 $sql= $conn->query("INSERT INTO `erp`.`clients` (`id`, `name`, `telephone`, `email`) VALUES (NULL, '$name', '$telephone', '$email');");

echo "Client Created" ;
header('Location: index.php');

}


?>
