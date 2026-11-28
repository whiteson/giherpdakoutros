<?php
session_start();
include_once('db.php');

//Take aaaa     baaaaaaaaackup first

$dir = "/media/petros/GIGASTONE/";
$filename = "backup" . date("YmdHis") . ".sql";

$db_host = "localhost";
$db_username = "petros";
$db_password = "themis1989";
$db_database = "erp";

$cmd = "mysqldump -h {$db_host} -u {$db_username} --password={$db_password} {$db_database}  > {$dir}{$filename}";
exec($cmd);



function debug($var, $title)
{
    echo "<h2>$title</h2><pre>";
    var_dump($var);
    echo '</pre>';
}

function reduce_stock($sales, $conn, $date, $date2)
{

    debug($date, 'date');
    debug($date2, 'date2');
    debug($sales, 'sales');
    // return 1;

    foreach ($sales as $sale) {
        $debug_log = '';

        $key = $sale['Itemcode'];
        $value = $sale['Quantity'];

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
                // $conn->query("UPDATE `erp`.`stock` SET `unit` = unit - $intvalue WHERE `stock`.`code` like '$found';");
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
        debug($debug_log, 'debug_log');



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
    $response = json_decode($response, true);
    debug($response, 'response sales');
    $response = $response->Data->Transactions;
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

    debug($products, 'products');

    if (count($products) > 0) {
        update_products($products, $conn);
    }
}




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