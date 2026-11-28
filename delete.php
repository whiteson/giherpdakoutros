<?php
session_start();
//$i=0;
$key_to_remove = $_GET['i'];
unset($_SESSION["cart_array"][$key_to_remove]);
sort($_SESSION["cart_array"]);
header("Location:checkout.php");
?>
