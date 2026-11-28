<?php
session_start();
include_once('../lock.php');
include_once('../db.php');
if($_POST["update"]){
$id = $_POST["id"];
$price = $_POST["grdColGROSSPRICE"];
$enable = $_POST["grdColMayTransact"];
$sql = " UPDATE  `yachtlig_live`.`products` SET  `grdColMayTransact` =  '$enable' WHERE  `products`.`ID` ='$id' ";
$sql2 =" UPDATE  `yachtlig_live`.`products` SET  `grdColGROSSPRICE` =  '$price' WHERE  `products`.`ID` ='$id'  ";

if ($conn->query($sql) === TRUE & $conn->query($sql2) === TRUE ) {
    echo "Record updated successfully";
}  


}
foreach($conn->query("SELECT `ID`, `grdColABBR`, `grdColNAME`, `grdColMeuIdBasicDescr`, `grdColGROSSPRICE`,`grdColMayTransact` FROM products WHERE grdColMayTransact='1' ") as $row){
        $product1 = $row['ID'];
	$product2 = $row['grdColABBR'];
	$product3 = $row['grdColNAME'];
	$product4 = $row['grdColMeuIdBasicDescr'];	
	$product5 = $row['grdColGROSSPRICE'];
	//$product5 = str_replace(",",".",$product5);	
	//$product6 = $row['grdColSuaName'];	
	//$product7 = $row['grdColBAL'];	
	$product8 = $row['grdColMayTransact'];	
	//product9 = $row['grdColCreUserDate'];
	//$product7 = "1";	
	//$product8 = "2";	
	$product9 = '';
	$productlist.= '<tr>
	                  <td>'.$product1.'</td>
	                  <td>'.$product2.'</td>
	                  <td>'.$product3.'</td>
	                  <td>'.$product4.'</td>
	                  <td>'.$product5.'</td>
	                  <td>'.$product6.'</td>
	                
	                  <td>'.$product8.'</td>
	                  <td>'.$product9.'</td></tr>';		
	}
function utf2latin($productlist) { 
   $productlist = htmlentities($productlist,ENT_COMPAT,'UTF-8'); 
   $productlist = html_entity_decode($productlist,ENT_COMPAT,'ISO-8859-1');  
  return html_entity_decode($productlist,ENT_COMPAT,'ISO-8859-1'); 
}
?>
<!doctype html>
<html class="no-js" lang="en">
  <head>
    <meta charset="iso-8859-7" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dakoutros</title>
    <link rel="stylesheet" href="css/foundation.css" /> 
    <script src="js/vendor/modernizr.js"></script>  
  </head> 
  
  <body> 
  <div class="panel"  style="display:block;position:fixed;width:100%;">
  <div class="large-5 columns"><h3>Upload</h3></div>
  
  <form enctype="multipart/form-data" method="post" action="test.php">
  <div class="large-5 columns"><input name="file1" type="file" /></div>
  <div class="large-2 columns"><input type="submit" value="Upload It" /></div>
  </form>
  </div>
  
  
  <table style="padding-top:95px">
    <thead ><th style="width:20px;visibility:hidden">1</th><th>Code</th><th>Description</th><th>Unit</th><th>Price</th><th>6</th><th>8</th><th>9</th></thead>
<?php
 echo utf2latin($productlist);
?>
  </table>
   
  
 
  
 
 
  	

<div class="panel">
2014. Erp Dakoutros.gr

</div>




   <script src="js/vendor/jquery.js"></script>
    <script src="js/foundation.min.js"></script>
    <script>
      $(document).foundation();
    </script>
    
    


 
    
    
    
</body>
</html>
