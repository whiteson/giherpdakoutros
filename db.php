<?php
$servername="localhost";
$username = "petros";
$password = "themis1989";
$dbname = "erp";
try {
	$conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password,[PDO::MYSQL_ATTR_LOCAL_INFILE => true]);
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
 }
catch(PDOException $e)
	{
	echo "Connection failed: " . $e->getMessage();
	}
?>
