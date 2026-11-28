<?php

include_once('db.php');



//apografi 1
foreach($conn->query("SELECT `erp`.`TABLE 30`.`CODE`,`erp`.`TABLE 29`.`posotita` FROM `erp`.`TABLE 30` INNER JOIN `erp`.`TABLE 29` WHERE `erp`.`TABLE 30`.`CODE` = `erp`.`TABLE 29`.`code` ") as $row){
	$table30code = $row[0];
	$tableposotita = $row[1];
		$SQL3 = "UPDATE  `erp`.`TABLE 30` SET  `STOCK` = ".$tableposotita." WHERE `erp`.`TABLE 30`.CODE = ".$table30code." " ;
	$conn2->query($SQL3) ;
echo $table30code  ; 
 
	}


?>
 

