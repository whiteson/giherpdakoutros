<?php
header('Content-Type:text/plain');
include_once('db.php');

$sql = "select `Sales`.`id`,`Sales`.`item_id`,`Sales`.`unit` from `Sales` inner join `Orders` on `Sales`.`order_id`=`Orders`.`id` where (`Orders`.`datetime` BETWEEN '2017-01-01' AND '2017-12-31')";


$id =array();
$code = array();
$unit = array();
foreach($conn->query($sql) as $row){

	array_push($id,$row[0]);
	array_push($code,$row[1]);
	array_push($unit,$row[2]);
}


$sql = "SELECT code FROM `Items2` ORDER BY `id` ASC";
foreach($conn->query($sql) as $row)
{
	$total = 0 ;
	for ($x = 0; $x <= count($id); $x++)
	{
		if ($row[0] == $code[$x])
			{
				
				$total+=$unit[$x];
			}

	}
echo "$row[0]\t$total\n";
	
}



	

?>