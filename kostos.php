<?php
session_start();
//include_once('lock.php');
include_once('db.php');
// Set local PHP vars from the POST vars sent from our form using the array
// of data that the $_FILES global variable contains for this uploaded file
$sql="TRUNCATE TABLE  `kostos`";
$conn->query($sql);
echo $sql;
$sql2="CHECK TABLE  `kostos`";
$conn->query($sql2);
echo $sql2;
$sql3="LOAD XML LOCAL INFILE  '/var/www/html/erp/uploads/kostos.xml' INTO TABLE `kostos` ROWS IDENTIFIED BY  '<ROW>'" ;
//$sql = "LOAD DATA LOCAL INFILE '$csvPathAndFile' INTO TABLE $tableName FIELDS TERMINATED BY ',' OPTIONALLY ENCLOSED BY '\\\"' ESCAPED BY '\\\\\\\\' LINES TERMINATED BY '\\\\r\\\\n';";
$dbname = "erp";
 system("mysql -u root -h localhost --password=root --local_infile=1 -e \"$sql3\" $dbname");
//$conn->query($sql3);
echo '<br>The file was Uploaded and new products took place.If you did not redirect follow that link<br /> ';


 

function convertXmlentitiestoUtf8($string){
$string=str_replace("&#192;","&#912;",$string);
$string=str_replace("&#193;","&#913;",$string);
$string=str_replace("&#194;","&#914;",$string);
$string=str_replace("&#195;","&#915;",$string);
$string=str_replace("&#196;","&#916;",$string);
$string=str_replace("&#197;","&#917;",$string);
$string=str_replace("&#198;","&#918;",$string);
$string=str_replace("&#199;","&#919;",$string);
$string=str_replace("&#200;","&#920;",$string);
$string=str_replace("&#201;","&#921;",$string);
$string=str_replace("&#202;","&#922;",$string);
$string=str_replace("&#203;","&#923;",$string);
$string=str_replace("&#204;","&#924;",$string);
$string=str_replace("&#205;","&#925;",$string);
$string=str_replace("&#206;","&#926;",$string);
$string=str_replace("&#207;","&#927;",$string);
$string=str_replace("&#208;","&#928;",$string);
$string=str_replace("&#209;","&#929;",$string);
$string=str_replace("&#210;","&#930;",$string);
$string=str_replace("&#211;","&#931;",$string);
$string=str_replace("&#212;","&#932;",$string);
$string=str_replace("&#213;","&#933;",$string);
$string=str_replace("&#214;","&#934;",$string);
$string=str_replace("&#215;","&#935;",$string);
$string=str_replace("&#216;","&#936;",$string);
$string=str_replace("&#217;","&#937;",$string);
$string=str_replace("&#218;","&#938;",$string);
$string=str_replace("&#219;","&#939;",$string);
$string=str_replace("&#220;","&#940;",$string);
$string=str_replace("&#221;","&#941;",$string);
$string=str_replace("&#222;","&#942;",$string);
$string=str_replace("&#223;","&#943;",$string);
$string=str_replace("&#224;","&#944;",$string);
$string=str_replace("&#225;","&#945;",$string);
$string=str_replace("&#226;","&#946;",$string);
$string=str_replace("&#227;","&#947;",$string);
$string=str_replace("&#228;","&#948;",$string);
$string=str_replace("&#229;","&#949;",$string);
$string=str_replace("&#230;","&#950;",$string);
$string=str_replace("&#231;","&#951;",$string);
$string=str_replace("&#232;","&#952;",$string);
$string=str_replace("&#233;","&#953;",$string);
$string=str_replace("&#234;","&#954;",$string);
$string=str_replace("&#235;","&#955;",$string);
$string=str_replace("&#236;","&#956;",$string);
$string=str_replace("&#237;","&#957;",$string);
$string=str_replace("&#238;","&#958;",$string);
$string=str_replace("&#239;","&#959;",$string);
$string=str_replace("&#240;","&#960;",$string);
$string=str_replace("&#241;","&#961;",$string);
$string=str_replace("&#242;","&#962;",$string);
$string=str_replace("&#243;","&#963;",$string);
$string=str_replace("&#244;","&#964;",$string);
$string=str_replace("&#245;","&#965;",$string);
$string=str_replace("&#246;","&#966;",$string);
$string=str_replace("&#247;","&#967;",$string);
$string=str_replace("&#248;","&#968;",$string);
$string=str_replace("&#249;","&#969;",$string);
$string=str_replace("&#250;","&#970;",$string);
$string=str_replace("&#251;","&#971;",$string);
$string=str_replace("&#252;","&#972;",$string);
$string=str_replace("&#253;","&#973;",$string);
$string=str_replace("&#254;","&#974;",$string);
$string=str_replace("&#255;","&#975;",$string);
$string = str_replace("&#39;", '-', $string);
$string = str_replace('"', '-', $string);
 return  $string ;
}



foreach($conn->query("SELECT * FROM kostos WHERE grdColMayTransact='1'  ") as $row){
                 echo '1';
      $product1 = $row['ID'];
	$product2 = $row['grdColABBR'];
	$product3 = $row['grdColNAME'];
	$product4 = $row['grdColMeuIdBasicDescr'];	
	$product5 = $row['grdColGROSSPRICE'];	
	$product5 = str_replace(",",".",$product5);
	$product5 = $product5*2;
	$product6 = $row['grdColSuaName'];	
	$product7 = $row['grdColBAL'];	
	$product8 = $row['grdColMayTransact'];	
	$product10 = $row['grdColRemarks'];	
	$product9 = $row['grdColCreUserDate'];
 	
 $product2conv = convertXmlentitiestoUtf8($product2);
 $product2enc = mb_convert_encoding( $product2conv, "UTF-8","HTML-ENTITIES" );
 
  $product3conv = convertXmlentitiestoUtf8($product3);
 $product3enc = mb_convert_encoding( $product3conv, "UTF-8","HTML-ENTITIES" );
 
 $product4conv = convertXmlentitiestoUtf8($product4);
 $product4enc = mb_convert_encoding( $product4conv, "UTF-8","HTML-ENTITIES" );
 
  $product6conv = convertXmlentitiestoUtf8($product6);
 $product6enc = mb_convert_encoding( $product6conv, "UTF-8","HTML-ENTITIES" );
 
 $product7conv = convertXmlentitiestoUtf8($product7);
 $product7enc = mb_convert_encoding( $product7conv, "UTF-8","HTML-ENTITIES" );
 
 $product8conv = convertXmlentitiestoUtf8($product8);
 $product8enc = mb_convert_encoding( $product8conv, "UTF-8","HTML-ENTITIES" ); 
 

 $product10conv = convertXmlentitiestoUtf8($product10);
 $product10enc = mb_convert_encoding( $product10conv, "UTF-8","HTML-ENTITIES" );
 	
	
 	$conn->query("INSERT INTO `kostos2`(`ID`, `grdColABBR`, `grdColNAME`, `grdColMeuIdBasicDescr`, `grdColGROSSPRICE`, `grdColSuaName`, `grdColBAL`, `grdColMayTransact`,`grdColRemarks`, `grdColCreUserDate`) VALUES ('$product1','$product2enc','$product3enc','$product4enc','$product5','$product6enc','$product7enc','$product8enc','$product10enc','$product9enc')");
 	
 

 	}
	

?>
<!doctype html>
<html class="no-js" lang="el">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dakoutros</title>
    
    
  </head>   
  <body> 
     Your items are fully uploaded , converted and update the erp.dakoutros.gr
     we did nott provide controll for deleted codes.
</body>
</html>
