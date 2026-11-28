<?php
include_once('db.php');
$sql = "SELECT * FROM Items2 ";
$results = $conn->query($sql);
$data = array();

$lines = 0;

foreach ($results as $row) {
    $lines += 1;
    if (true || $row['code'] == 'ΚΛΕΙΔΑΡ/Α4/55') {
        if (true) {
            echo $row['code'];
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://times.dakoutros.gr/update_items.php");
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $serialize_row = json_encode($row, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, "data=$serialize_row");
            $server_output = curl_exec($ch);
            // var_dump($server_output);
            // $output = iconv("UTF-8", "ISO-8859-1//TRANSLIT", $server_output);
            curl_close($ch);
        }
    }
}
exit;
