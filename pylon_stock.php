<?php
session_start();
include_once('db.php');

//take a back up first



$dir = "/media/petros/GIGASTONE/";
$filename = "backup" . date("YmdHis") . ".sql";

$db_host = "localhost";
$db_username = "petros";
$db_password = "themis1989";
$db_database = "erp";

$cmd = "mysqldump -h {$db_host} -u {$db_username} --password={$db_password} {$db_database}  > {$dir}{$filename}";
exec($cmd);
echo $cmd;
$dir = "/home/petros/Documents/";
$cmd = "mysqldump -h {$db_host} -u {$db_username} --password={$db_password} {$db_database}  > {$dir}{$filename}";
echo $cmd;
exec($cmd);

function debug($var, $title)
{
    echo "<h2>$title</h2><pre>";
    var_dump($var);
    echo '</pre>';
}

function reduce_stock($sales, $conn, $date, $date2)
{

    // debug($date, 'date');
    // debug($date2, 'date2');
    // debug($sales, 'sales');
    //  return 1;

    foreach ($sales as $sale) {
        $debug_log = '';

        $key = $sale->Itemcode;
        $value = $sale->Quantity;

        $intvalue = intval($value);
        $sql = "select * from `erp`.`stock` WHERE `stock`.`code` like '$key' limit 1;  ";
        $results = $conn->query($sql);
        // var_dump($results);
        $isfound = false;
        foreach ($results as $row) {
            $isfound = true;
            $found = $row['code'];
            $quantity =  $row['unit'];

            if ($found != '') {
                $debug_log .= "Found code <b>$found</b> with stock <b>$quantity</b>";
                $changed[$found] = $quantity;
                $conn->query("UPDATE `erp`.`stock` SET `unit` = unit - $intvalue WHERE `stock`.`code` like '$found';");
                $sql = "select * from `erp`.`stock` WHERE `stock`.`code` = '$found';  ";
                $resultscheck = $conn->query($sql);
                foreach ($resultscheck as $resultschecked) {
                    $quantityto = $resultschecked['unit'];
                }
                $debug_log .= "-Code $key had stock <b>$quantity</b>, sales was  <b>$intvalue</b>, changed to <b>$quantityto</b>";
            } else {
                $debug_log .= "Empty code";
                $lostlines[$key] = $quantity;
            }
        }
        if ($isfound === false) {
            $debug_log .= "Did not Find code <b>$key</b> with stock <b>$quantity</b> sales was $intvalue ";
            $lostlines[$key] = $quantity;
        }
        //echo $debug_log;
        //debug($debug_log, 'debug_log');



        $sql = "INSERT INTO `pylon_sales` (`id`, `fromdate`, `tilldate`, `log`) VALUES (NULL, '$date', '$date2', '$debug_log');";
        $conn->query($sql);
    }
}

function fix_stock_pistotika($sales, $conn, $date, $date2)
{

    // debug($date, 'date');
    // debug($date2, 'date2');
    // debug($sales, 'sales');
    //  return 1;

    foreach ($sales as $sale) {
        $debug_log = '';

        $key = $sale->Itemcode;
        $value = $sale->Quantity;

        $intvalue = intval($value);
        $sql = "select * from `erp`.`stock` WHERE `stock`.`code` like '$key' limit 1;  ";
        $results = $conn->query($sql);
        // var_dump($results);
        $isfound = false;
        foreach ($results as $row) {
            $isfound = true;
            $found = $row['code'];
            $quantity =  $row['unit'];

            if ($found != '') {
                $debug_log .= "Found code <b>$found</b> with stock <b>$quantity</b>";
                $changed[$found] = $quantity;
                $conn->query("UPDATE `erp`.`stock` SET `unit` = unit + $intvalue WHERE `stock`.`code` like '$found';");
                $sql = "select * from `erp`.`stock` WHERE `stock`.`code` = '$found';  ";
                $resultscheck = $conn->query($sql);
                foreach ($resultscheck as $resultschecked) {
                    $quantityto = $resultschecked['unit'];
                }
                $debug_log .= "-Code $key had stock <b>$quantity</b>, sales_pisstoriko was  <b>$intvalue</b>, changed to <b>$quantityto</b>";
            } else {
                $debug_log .= "Empty code";
                $lostlines[$key] = $quantity;
            }
        }
        if ($isfound === false) {
            $debug_log .= "Did not Find code <b>$key</b> with stock <b>$quantity</b> sales_pisstoriko was $intvalue ";
            $lostlines[$key] = $quantity;
        }
        //echo $debug_log;
        //debug($debug_log, 'debug_log');



        $sql = "INSERT INTO `pylon_sales` (`id`, `fromdate`, `tilldate`, `log`) VALUES (NULL, '$date', '$date2', '$debug_log');";
        $conn->query($sql);
    }
}

function getcookie($url, $data)
{
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $headers = array(
        "Content-Type: application/json",
    );
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
    $response = curl_exec($curl);

    //fix rresult to proper json
    // $response = str_replace('\n', '', $response);
    // $response = rtrim($response, ',');
    $response = "[" . trim($response) . "]";
    $response = json_decode($response, true);
    //second json to fix
    $response = $response[0]['Result'];
    $response = str_replace('\n', '', $response);
    $response = rtrim($response, ',');
    $response = json_decode($response, true);

    $cookie = $response['cookie'];
    return $cookie;
}

function getsales($url_sales, $data_sales)
{
    $sales = false;

    $curl = curl_init($url_sales);
    curl_setopt($curl, CURLOPT_URL, $url_sales);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $headers = array(
        "Content-Type: application/json",
    );
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data_sales);
    $response = curl_exec($curl);


    $response = "[" . trim($response) . "]";
    $response = json_decode($response, true);

    //  var_dump(json_decode($response[0]['Result'])->Data->Transactions);

     // exit;
    // 2nd json fix
    $response = $response[0]['Result'];
    // $response = str_replace('\n', '', $response);
    // $response = rtrim($response, ',');
    $response = json_decode($response);
 
    $response = $response->Data->Transactions;
    // debug($response, 'response sales');
    // exit;

    return $response;
}

function getproducts($url_products, $data_products)
{
    $sales = false;

    $curl = curl_init($url_products);
    curl_setopt($curl, CURLOPT_URL, $url_products);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

    $headers = array(
        "Content-Type: application/json",
    );
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $data_products);
    $response = curl_exec($curl);

    //var_dump($response);

    //fix rresult to proper json
    // $response = str_replace('\n', '', $response);
    // $response = rtrim($response, ',');
    $response = "[" . trim($response) . "]";
    $response = json_decode($response, true);
    
    // 2nd json fix
    $response = $response[0]['Result'];

    $response = json_decode($response);

    //debug($response, 'response');
    $response = $response->Data->Items;

    //var_dump(($response));
    return $response;
}

function update_products($products, $conn)
{
    foreach ($products as $product) {
        // $code = str_replace("'", '', $product['ITEMCODE']);
        // $name = str_replace("'", '', $product['ITEMNAME']);
        // $comments = $product['HECOMMENTS'];
        // $active = $product['HEACTIVE'];
        // $price = $product['WHOLESALEPRICE'] * 2;

        $code = str_replace("'", '', $product->ITEMCODE);
        $name = str_replace("'", '', $product->ITEMNAME);
        $comments = $product->HECOMMENTS;
        $active = $product->HEACTIVE;
        $price = $product->WHOLESALEPRICE * 2;


        if ($active == '1') {

            // $conn->query("INSERT INTO `erp`.`Items2` (`id`, `code`, `description`, `price1`, `unit`, `stock`, `auto`, `cost`,`grdColRemarks`) 
            // VALUES (null,'$code','$name','$price','','','auto','cost','$comments');");

            // echo ("INSERT INTO `erp`.`Items2` (`id`, `code`, `description`, `price1`, `unit`, `stock`, `auto`, `cost`,`grdColRemarks`) 
            //     VALUES (null,'$code','$name','$price','','','auto','cost','$comments');");
            // echo '<br>';

            $conn->query("INSERT INTO `erp`.`Items2` (`id`, `code`, `description`, `price1`, `unit`, `stock`, `auto`, `cost`,`grdColRemarks`) 
                VALUES (null,'$code','$name','$price','','','auto','cost','$comments');");
            // echo '<br>';

            //add the new code that are not in stock table 
            $sql = "SELECT count(*) as total FROM `stock` WHERE code LIKE '$code' ;";

            $result = $conn->query($sql);
            $data =  $result->fetch(PDO::FETCH_ASSOC);
            if ($data['total'] < 1) {
                $conn->query("INSERT INTO `erp`.`stock` ( `code`) VALUES ('$code');");
            }
        }
    }
}

$url_cookie = 'http://192.168.1.28:7024/exesjson/elogin';
$data_cookie = json_encode(array(
    'apicode' => 'YHKWKI0TXIYYLSA',
    'applicationname' => 'Hercules.MyPylonCommercial',
    'databasealias' => 'dakoutros_nc',
    'username' => 'admin',
    'password' => 'admin',
));

$cookie = getcookie($url_cookie, $data_cookie);
//var_dump($cookie);

$date = '';
$url_sales = 'http://192.168.1.28:7024/exesjson/getdata';
$url_products = 'http://192.168.1.28:7024/exesjson/getdata';
// $date = '2022-03-14 15:00:00';
// $date = '2022-03-13 12:00:00';
// $date2 = '2022-04-07 12:00:00';
//2nd batch //3rd batch
// $date = '2022-04-10 12:00:00';
// $date2 = '2022-04-12 08:00:00';

//createe     aaa record for updates stock
$timestamp = date('Y-m-d H:i:s');
$cron_run = date('Y-m-d');
// $cron_run = '2022-04-12';

$fix_time = date('Y-m-d', strtotime($cron_run . '-1 day'));

$date = $fix_time.' 08:00:00';
// echo '<br>';
$date2 = $cron_run.' 08:00:00';

// $cron_run= 'custome_run';
// $date = '2022-04-12 08:00:00';
// $date2 = '2022-04-13 08:00:00';


// $cron_run= 'custome_run-2';
// $date = '2022-04-16 08:00:00';
// $date2 = '2022-04-18 08:00:00';


// $date3 = date('Y-m-d H:i:s', strtotime($date . '+1 day'));
// $date4 = date('Y-m-d H:i:s', strtotime($date . '+1 day'));


// exit;
//Check date if cron has runn exit the script;

$sql = "select * from `pylon_cron` where `date_run` like  '$cron_run' limit 1";
$foundcron = $conn->query($sql);
if(is_object($foundcron)){
    foreach($foundcron as $row){
        // debug($row, 'row');
    }
    if(($row['date_run'])){
        echo 'found same date in pylon_cron abort';
        exit;
    }
}


$sql = "INSERT INTO `pylon_cron` (`id`, `fromdate`, `tilldate`, `time_run`, `date_run`) 
VALUES (NULL, '$date', '$date2', '$timestamp', '$cron_run');";
$conn->query($sql);

// $date = '2022-04-07 12:00:01';
// $date2 = '2022-04-07 23:00:00';


// $date2 = '2022-03-15 15:00:00';
// $date2 = date('Y-m-d H:i:s', strtotime($date . '+1 day'));


// if (isset($_GET['date'])) {
//     $date = urldecode($_GET['date']);
// }




// $data_products = json_encode(array(
//     'cookie' => $cookie,
//     'apicode' => 'YHKWKI0TXIYYLSA',
//     "entitycode" => "Items",
//     "packagenumber" => 5,
//     "packagesize" => 2000
// ));

// // Products UPDATE

$sql = "TRUNCATE TABLE  `Items2`";
$conn->query($sql);
echo $sql;
sleep(1);
$sql2 = "CHECK TABLE  `Items2`";
$conn->query($sql2);
sleep(1);

for ($i = 1; $i < 15; $i++) {

    $data_products = json_encode(array(
        'cookie' => $cookie,
        'apicode' => 'YHKWKI0TXIYYLSA',
        "entitycode" => "Items",
        "packagenumber" => $i,
        "packagesize" => 1000
    ));
    $products = getproducts($url_products, $data_products);

    // debug($products, 'products');

    if (count($products) > 0) {
        update_products($products, $conn);
    }
}



// "entitycode" => "LastTrans", changed to LastTransAonly because lasttrans brought ΔΕΠ-Χ δελτια επιστροφης

$data_sales = json_encode(array(
    'cookie' => $cookie,
    'apicode' => 'YHKWKI0TXIYYLSA',
    "entitycode" => "LastTransAonly",
    // "entitycode" => "LastTrans",
    "packagenumber" => 1,
    "packagesize" => 2000,
    "extras" => "{\"@creationdate\":\"$date\",\"@enddate\":\"$date2\"}"
));

for ($i = 1; $i < 20; $i++) {

    $data_sales = json_encode(array(
        'cookie' => $cookie,
        'apicode' => 'YHKWKI0TXIYYLSA',
        "entitycode" => "LastTransAonly",
        // "entitycode" => "LastTrans",
        "packagenumber" => $i,
        "packagesize" => 1000,
        "extras" => "{\"@creationdate\":\"$date\",\"@enddate\":\"$date2\"}"
    ));
    $sales = getsales($url_sales, $data_sales, $date, $date2);

    if (count($sales) > 0) {
        reduce_stock($sales, $conn, $date, $date2);
    }
}



///epistrofes pistotika 
$data_sales = json_encode(array(
    'cookie' => $cookie,
    'apicode' => 'YHKWKI0TXIYYLSA',
    "entitycode" => "LastTransPIS",
    "packagenumber" => 1,
    "packagesize" => 2000,
    "extras" => "{\"@creationdate\":\"$date\",\"@enddate\":\"$date2\"}"
));

for ($i = 1; $i < 20; $i++) {

    $data_sales = json_encode(array(
        'cookie' => $cookie,
        'apicode' => 'YHKWKI0TXIYYLSA',
        "entitycode" => "LastTransPIS",
        "packagenumber" => $i,
        "packagesize" => 1000,
        "extras" => "{\"@creationdate\":\"$date\",\"@enddate\":\"$date2\"}"
    ));
    $pistotika = getsales($url_sales, $data_sales, $date, $date2);

echo '<pre>';

//var_dump($pistotika);
echo '</pre>';
    if (count($pistotika) > 0) {
   fix_stock_pistotika($pistotika, $conn, $date, $date2);
    }
}



///INCLUDE LAST   TRANSAONLY

// $data_sales = json_encode(array(
//     'cookie' => $cookie,
//     'apicode' => 'YHKWKI0TXIYYLSA',
//     "entitycode" => "LastTransAonly",
//     "packagenumber" => 1,
//     "packagesize" => 2000,
//     "extras" => "{\"@creationdate\":\"$date\",\"@enddate\":\"$date2\"}"
// ));

// for ($i = 1; $i < 20; $i++) {

//     $data_sales = json_encode(array(
//         'cookie' => $cookie,
//         'apicode' => 'YHKWKI0TXIYYLSA',
//         "entitycode" => "LastTransAonly",
//         "packagenumber" => $i,
//         "packagesize" => 1000,
//         "extras" => "{\"@creationdate\":\"$date\",\"@enddate\":\"$date2\"}"
//     ));
//     $sales = getsales($url_sales, $data_sales, $date, $date2);

//     if (count($sales) > 0) {
//         reduce_stock($sales, $conn, $date, $date2);
//     }
// }


////LASTTRANSAONLY




//$products = getproducts($url_products, $data_products);
// debug($products, 'products');
//ITEMCODE
//ITEMNAME
// HECOMMENTS

// echo date('Y-m-d');
// echo date('Y-m-d',(strtotime ( '-1 day' , strtotime ( $date) ) ) );


// debug($date, 'from');
// debug($date2, 'till');
// debug($date2, 'date3');


//update_products($products,$conn);


?>

<?php include_once('header-index.php'); ?>

<!-- <h3>Update Products</h3>
<table>

    <thead>
        <tr>
            <th>Code</th>
            <th>Quantity</th>
        </tr>
    </thead>
    <tbody>

        <?php

        // foreach ($sales as $sale) {
        //     echo '<tr><td>' . $sale['Itemcode'] . '</td><td>' . $sale['Quantity'] . '</td></tr>';
        // }
        ?>
    </tbody>

</table> -->

<?php include_once('footer-index.php'); ?>