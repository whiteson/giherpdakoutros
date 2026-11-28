<?php
session_start();
include_once('lock.php');
include_once('newdb.php');
 

// Check if image file is a actual image or fake image
if(isset($_POST["submit"])) {
   //////
//properties of the uploaded file
$name= $_FILES["file"]["name"];
$type= $_FILES["file"]["type"];
$size= $_FILES["file"]["size"];
$temp= $_FILES["file"]["temp_name"];
$error= $_FILES["file"]["error"];

if ($error > 0)
    die("Error uploading file! code $error.");
else
   {
    if($type=="application/xml")//condition for the file
    {
    move_uploaded_file($temp, "uploads/" .$name);
     echo "Upload complete!";
     echo $temp;
     echo $name; 
     
    }
    else
    {
       die("Format  not allowed !");
     }
}

   
   
   /////
}
?>