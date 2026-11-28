<?php
session_start();
//include_once('lock.php');
//include_once('newdb.php');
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
// Set local PHP vars from the POST vars sent from our form using the array
// of data that the $_FILES global variable contains for this uploaded file
$fileName = $_FILES["file1"]["name"]; // The file name
$fileTmpLoc = $_FILES["file1"]["tmp_name"]; // File in the PHP tmp folder
$fileType = $_FILES["file1"]["type"]; // The type of file it is
$fileSize = $_FILES["file1"]["size"]; // File size in bytes
$fileErrorMsg = $_FILES["file1"]["error"]; // 0 for false... and 1 for true
// Specific Error Handling if you need to run error checking
if (!$fileTmpLoc) { // if file not chosen
    echo "ERROR: Please browse for a file before clicking the upload button.";
    exit();
} else if($fileSize > 5000000) { // if file is larger than we want to allow
    echo "ERROR: Your file was larger than 50kb in file size.";
    unlink($fileTmpLoc);
    exit();
} else if (!preg_match("/.(xml|jpg|png)$/i", $fileName) ) {
     // This condition is only if you wish to allow uploading of specific file types    
     echo "ERROR: Your image was not .gif, .jpg, or .png.";
     unlink($fileTmpLoc);
     exit();
}
move_uploaded_file($fileTmpLoc, "uploads/$fileName");
if (!file_exists("uploads/$fileName")) {
    echo "ERROR: File not uploaded<br /><br />";
    echo "Check folder permissions on the target uploads folder is 0755 or looser.<br /><br />";
    echo "Check that your php.ini settings are set to allow over 2 MB files, they are 2MB by default.";
    exit();
}
echo "The file named <strong>$fileName</strong> uploaded successfuly.<br /><br />";
echo "It is <strong>$fileSize</strong> bytes in size.<br /><br />";
echo "It is a <strong>$fileType</strong> type of file.<br /><br />";
echo "The Error Message output for this upload is: <br />$fileErrorMsg";
chmod("uploads/xml.xml",0755);
$sql="TRUNCATE TABLE  `products`";
$conn->query($sql);
echo $sql;
sleep(3);
$sql2="CHECK TABLE  `products`";
$conn->query($sql2);
sleep(3);
echo $sql2;
$sql3="LOAD XML LOCAL INFILE  '/home/yachtlig/public_html/erp/uploads/xml.xml' INTO TABLE products ROWS IDENTIFIED BY  '<ROW>'" ;
$conn->query($sql3);
sleep(3);
echo 'The file was Uploaded and new products took place.If you did not redirect follow that link<br /><a href="test4.php"><h3>Convert charset</h3></a> ';
header('Location:test4.php');
?>