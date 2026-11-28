<?php
//include_once('dblive.php');
$servername="localhost";
$username = "yachtlig_erp";
$password = "Whiteson!^(&(!(&^%!";
$dbname = "yachtlig_erp2";
try {
	$conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password,array(PDO::MYSQL_ATTR_LOCAL_INFILE => true));
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
 }
catch(PDOException $e)
	{
	echo "Connection failed: " . $e->getMessage();
	}

$sql="TRUNCATE TABLE  `products2`";
$conn->query($sql);
echo $sql;
sleep(3);
$sql2="CHECK TABLE  `products2`";
$conn->query($sql2);
sleep(3);
$sql="TRUNCATE TABLE  `Items2`";
$conn->query($sql);
echo $sql;
sleep(3);
$sql2="CHECK TABLE  `Items2`";
$conn->query($sql2);
sleep(3);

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

foreach($conn->query("SELECT `ID`, `grdColABBR`, `grdColNAME`, `grdColMeuIdBasicDescr`, `grdColGROSSPRICE`,`grdColMayTransact` FROM products WHERE grdColMayTransact='1'  ") as $row){

                     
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
 	
//	$product3 = iconv(mb_detect_encoding($product3, mb_detect_order(), true), "UTF-8", $product3);
 // $product3 = htmlentities2utf8($product3) ;
 // $product3 = utf8_decode($product3);

 //$product3 = mb_convert_encoding( $product3, "WINDOWS-1252", "HTML-ENTITIES" );
	
 	$conn->query("INSERT INTO `products2`(`ID`, `grdColABBR`, `grdColNAME`, `grdColMeuIdBasicDescr`, `grdColGROSSPRICE`, `grdColSuaName`, `grdColBAL`, `grdColMayTransact`, `grdColCreUserDate`) VALUES ('$product1','$product2enc','$product3enc','$product4enc','$product5','$product6enc','$product7enc','$product8enc','$product9enc')");
 	
 	
 	$conn->query("INSERT INTO `Items2`(`id`, `code`, `auto`, `description`, `price1`,  `stock`) VALUES ('$product1','$product2enc','$product3enc','$product4enc','$product5','$product7enc')");
 	
	$productlist.= '<tr>
	                  <td>id:'.$product1.'</td>
	                  <td>'.$product2enc.'</td>
	                  <td>'.$product3enc.'</td>
	                  <td>'.$product4enc.'</td>
	                  <td>'.$product5.'</td>
	                  <td>'.$product6enc.'</td>
	                  <td>'.$product7enc.'</td>
	                  <td>'.$product8enc.'</td>
	                  <td>'.$product9enc.'</td></tr>';	
	                                	
	}
	//$productlist = iconv('UTF-8', 'WINDOWS-1250', $productlist);
 
 //$utf8string = html_entity_decode(preg_replace("/U\+([0-9A-F]{4})/", "&#x\\1;", $productlist), ENT_NOQUOTES, 'UTF-8');
//htmlentities2utf8 ($string);
 //$utf8string = urlencode($utf8string);
 //$utf8string = w1250_to_utf8($utf8string);
 
// $utf8string = utf8_decode($utf8string);

 // $utf8string = mb_convert_encoding( $productlist, "Windows-1252", "HTML-ENTITIES" );
 
 
 
 
// $utf8string = convertXmlentitiestoUtf8($productlist);
 //echo  mb_convert_encoding( $utf8string, "UTF-8","HTML-ENTITIES" );
  


//echo $productlist ;

    
 // $utf8string = w1250_to_utf8($utf8string);
 

  //  $output = htmlentities($productlist, ENT_NOQUOTES, 'WINDOWS-1252'); 
// $productlist =  html_entity_decode ( $productlist ,  ENT_QUOTES|HTML ,  $encoding = ini_get("ISO-8858-1")  )    ;
 //echo $productlist ;


  

 
//   echo $output ; 


 //   $output = mb_convert_encoding($productlist, 'UTF-8', 'WINDOWS-1252'); 
 //   echo $output ; 
    
 //   $ouput = htmlentities($productlist); 

 //echo $output ; 
// echo $utf8string ; 
  
 
 
 
 // $productlist = iconv(mb_detect_encoding($productlist, mb_detect_order(), true), "UTF-8", $productlist);
 // $productlist = htmlentities2utf8($productlist) ;
 // $productlist = utf8_decode($productlist);
    //  $productlist = iconv('ASCII', 'UTF-8//TRANSLIT', $productlist);
 
   
     
	
//echo $productlist ; 
	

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