<?php


$filename = 'uploads/'.date('Y-m-d')."tim-upload.txt";
$myfile = fopen($filename, "w") or die("Unable to open file!");

$txt = "---";
fwrite($myfile, $txt);

fclose($myfile);

print $myfile;
?>