<?php
session_start();
include_once('db.php');
//include_once('lock.php');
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
} else if ($fileSize > 5000000) { // if file is larger than we want to allow
    echo "ERROR: Your file was larger than 50kb in file size.";
    unlink($fileTmpLoc);
    exit();
} else if (!preg_match("/.(xml|csv|png)$/i", $fileName)) {
    // This condition is only if you wish to allow uploading of specific file types    
    echo "ERROR: Your image was not .gif, .jpg, or .png.";
    unlink($fileTmpLoc);
    exit();
}
if (move_uploaded_file($fileTmpLoc, "uploads/$fileName"))
    echo "THe file is moved !";
if (!file_exists("uploads/$fileName")) {
    echo "ERROR: File not uploaded<br /><br />";
    echo "Check folder permissions on the target uploads folder is 0755 or looser.<br /><br />";
    echo "Check that your php.ini settings are set to allow over 2 MB files, they are 2MB by default.";
    exit();
}
echo "The file named <strong>$fileName</strong> uploaded successfuly.<br /><br />";
echo "It is <strong>$fileSize</strong> bytes in size.<br /><br />";
echo "It is a <strong>$fileType</strong> type of file.<br /><br />";
echo "<br />$fileErrorMsg";
chmod("uploads/1.csv", 0755);

$totalsales = array();
if ($file = fopen("uploads/1.csv", "r")) {
    while (!feof($file)) {
        $line = fgets($file);
        $dataline = explode(';', $line);

        $totalsales[$dataline[1]] = $dataline[2];
    }
    fclose($file);
} else {
    echo 'no file';
}

// var_dump($totalsales);
$lines = count($totalsales);
echo "Found<b> " . $lines . ' </b>lines file uploaded<br>';

echo 'Updating DATABASE<br>';
$changed = array();

$lostlines = array();
foreach ($totalsales as $key => $value) {
    $intvalue = intval($value);
    $sql = "select * from `erp`.`stock` WHERE `stock`.`code` = '$key';  ";
    $results = $conn->query($sql);
    // var_dump($results);
    $isfound = false;
    foreach ($results as $row) {
        $isfound = true;
        $found = $row['code'];
        //  var_dump($found);
        //  echo '-';
        // exit;
        $quantity =  $row['unit'];

        //echo '<h1>'.$quantity.'<h1>';
        if ($found != '') {
            echo "Found code <b>$found</b> with stock <b>$quantity</b><br>";
            $changed[$found] = $quantity;

            $conn->query("UPDATE `erp`.`stock` SET `unit` = unit - $intvalue WHERE `stock`.`code` = '$found';");

            //error checking if value updated..

            $sql = "select * from `erp`.`stock` WHERE `stock`.`code` = '$found';  ";
            $resultscheck = $conn->query($sql);
            foreach ($resultscheck as $resultschecked) {
                // $quantity;

                $quantityto = $resultschecked['unit'];
            }

            echo "<h5>Code $key had stock <b>$quantity</b>, sales was  <b>$intvalue</b>, changed to <b>$quantityto<b>  </h5>";
        } else {

            echo "<p style=\"color:red\">Did not Find code <b>$found</b> with stock <b>$quantity</b><br></p>";
            $lostlines[$key] = $quantity;
        }
    }
    if ($isfound === false) {

        echo "<p style=\"color:red\">Did not Find code <b>$found</b> with stock <b>$quantity</b><br></p>";
        $lostlines[$key] = $quantity;
    }
}



$backupfile = 'uploads/' . date('Y-m-d') . "tim-upload.txt";
copy('uploads/1.csv', $backupfile);

// exit;


// $sql1= "TRUNCATE TABLE `singular`";
// $conn->query($sql1);
// $sql2 = "CHECK TABLE `singular`" ;
// $conn->query($sql2);
// $sql3=" LOAD DATA LOCAL INFILE 'uploads/1.csv' INTO TABLE `singular` FIELDS TERMINATED BY ';' LINES TERMINATED BY '\n'  " ;
// $dbname = "erp";
// system("mysql -u root -h localhost --password=root --local_infile=1 -e \"$sql3\" $dbname");
// // $conn->query($sql3);
// $sql4 = "SELECT * FROM singular" ;

// $filename = 'uploads/'.date('Y-m-d')."tim-upload.txt";
// $myfile = fopen("$filename", "w") or die("Unable to open file!");
// $txt="";






// foreach($conn->query($sql4) as $row){
// $getcode = $row['code'];
// $getquantity = $row['quantity'] ;
//  $sql2= $conn->query("UPDATE `erp`.`stock` SET `unit` = unit - '$getquantity' WHERE `stock`.`code` = '$getcode';");  
// echo "$getcode : $getquantity <br />" ;

// $txt .= "$getcode    $getquantity\n";

// } 

// fwrite($myfile, $txt);
// fclose($myfile);

?>

<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ErP - Dakoutros</title>
    <link rel="stylesheet" href="css/foundation.css" />
    <link rel="stylesheet" href="css/foundation_icons_all/foundation_icons_general/sass/general_foundicons.scss" />



    <style>
        @font-face {
            font-family: 'general_Foundicons';
            src: url('css/foundation_icons_all/foundation_icons_general/fonts/general_foundicons.eot');
            src: url('css/foundation_icons_all/foundation_icons_general/fonts/general_foundicons.eot?#iefix') format('embedded-opentype'),
                url('css/foundation_icons_all/foundation_icons_general/fonts/general_foundicons.woff') format('woff'),
                url('css/foundation_icons_all/foundation_icons_general/fonts/general_foundicons.ttf') format('truetype'),
                url('css/foundation_icons_all/foundation_icons_general/fonts/general_foundicons.svg#Foundicons') format('svg');
            font-weight: normal;
            font-style: normal;
        }

        [class*="foundicon-"] {
            display: inline;
            width: auto;
            height: auto;
            line-height: inherit;
            vertical-align: baseline;
            background-image: none;
            background-position: 0 0;
            background-repeat: repeat;
        }

        [class*="foundicon-"]:before {
            font-family: "[set]Foundicons";
            font-weight: normal;
            font-style: normal;
            text-decoration: inherit;
        }
    </style>


</head>

<body style="background: white">


    <h2>Lost<?php echo count($lostlines); ?> </h2>
    <p>

        <?php var_dump($lostlines); ?>
    </p>
    ----------



    <h2>Found <?php echo count($changed); ?> </h2>
    <p>
        <?php //var_dump($found); 
        ?>
    </p>

    <?php //var_dump($changed); 
    ?>


    <?php

    echo 'The file was Uploaded and sales update stock!';
    echo $txt;

    ?>

</body>

</html>