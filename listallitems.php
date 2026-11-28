<?php
session_start();
include_once('lock.php');
$code = $_GET['code'];
include_once('db.php');
foreach($conn->query("SELECT * FROM Items WHERE code='".$code."'   ") as $row){
        $product_id = $row['id'];
	$product_code = $row['code'];
	$product_price = $row['price1'];
	$product_description = $row['description'];	
	}
//$stmt = $conn->prepare("SELECT * FROM Items WHERE code LIKE 'ΑΝΤ' ")	;
//$stmt->execute();
//$result = $stmt->fetchAll();
foreach($conn->query("SELECT code,description FROM Items   ") as $row){
        
	 $itemlist .= '<li><a href="?code='.$row['code'].'">'.'<em>Κωδ: </em> '.$row['code'].' &bull;<em> Περ.: </em>'.$row['description'].'</a></li>';
	
	}
	
	print($itemlist);
?>



