<?php
session_start();
include_once('lock.php');
$user_id = $_SESSION['userid'];
include_once('db.php');
$clientId = $_GET['clientid'];

$sql3 = "SELECT Sales.id, Sales.item_id, Sales.unit, Sales.price, Sales.total, Sales.order_id,Sales.client_status,Orders.date
FROM clientsorders
INNER JOIN Sales
ON Sales.order_id=clientsorders.orderid
INNER JOIN Orders
ON Orders.id = Sales.order_id
WHERE clientsorders.clientid = '" . $clientId . "'  ";


$results = ' 
<table>
  <tr>
  <td>Ημ/νία</td>
  <td>Κωδικός</td>
    <td>Τεμάχια</td>
    <td>Τιμή</td>
    <td>Σύνολο Γραμμής</td>

    <td>Κατάσταση Πληρωμής</td>
    <td>Επιλογή Ακύρωσης</td>
    <td>Επιλογή Επιστροφής</td>
</tr>

';


foreach ($conn->query($sql3) as $row) {

  // var_dump($row  );
  $sales_id = $row['id'];
  $itemid = $row['item_id'];
  $unit = $row['unit'];
  $price = $row['price'];
  $total = $row['total'];
  $orderid = $row['order_id'];
  $client_status = $row['client_status'];
  $order_date = $row['date'];




  if ($client_status == '') {
    $pay_button = ' <td><div data-action="pay" data-saleid="' . $sales_id . '" class=" actionbutton tiny button" value="ΠΛΗΡΩΜΉ">ΠΛΗΡΩΜΉ</div></td>';
    $cancel_button = '<td>Payment awaiting</td>';
    $return_button = '<td><div data-action="return" data-code="' . $itemid . '"  data-unit="' . $unit . '" data-saleid="' . $sales_id . '" class=" warning actionbutton tiny button" value="Επιστροφή">Επιστροφή</div></td></td>';

    //overide pay  button 
    if (intval($unit) < 0) {
      $pay_button = '<td><span class="warning">Επίστροφη</span> για ενεργοποίηση πληρώμης</td>';
    }
  } else {
    $pay_button = ' <td>' . $client_status . '</td>';
    $cancel_button = '<td><div  data-action="cancel" data-saleid="' . $sales_id . '" class="actionbutton tiny button alert" value="AΚΥΡΩΣΗ">AΚΥΡΩΣΗ </div></td>';
    $return_button = '<td>Return</td>';
  }

  


  $results .= ' 
		<tr>
      <td>' . $order_date . '</td>
      <td>' . $itemid . '</td>
      <td>' . $unit . '</td>
      <td>' . $price . '</td>
      <td>' . $total . '</td>
      ' . $pay_button . '
      ' . $cancel_button . '
      ' . $return_button . '
    </tr>

	 ';
}

$results .= '</table>';



$sql3 = "SELECT * FROM clients WHERE id = '" . $clientId . "'  ";
foreach ($conn->query($sql3) as $row) {
  $name = $row['name'];
  $telephone = $row['telephone'];
  $email = $row['email'];
}


if (isset($_POST['name'])) {
  $name = $_POST['name'];
  $telephone = $_POST['telephone'];
  $email = $_POST['email'];

  $sql3 = "UPDATE  `erp`.`clients` SET  `name` =  '$name' WHERE  `clients`.`id` ='$clientId' ;";
  $conn->query($sql3);

  $sql3 = "UPDATE  `erp`.`clients` SET  `telephone` =  '$telephone' WHERE  `clients`.`id` ='$clientId';";
  $conn->query($sql3);

  $sql3 = "UPDATE  `erp`.`clients` SET  `email` =  '$email' WHERE  `clients`.`id` ='$clientId';";
  $conn->query($sql3);
}

?>



<!doctype html>
<html class=" " lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ErP - Dakoutros</title>
  <link rel="stylesheet" href="css/foundation.css" />
  <script src="js/vendor/modernizr.js"></script>
  <style>
    #saled:hover {
      opacity: 0.9
    }

    #saled {
      opacity: 0.1
    }
  </style>

</head>

<body>
  <div class="row panel">
    <img class="right" style="max-width:50px" src="<?php echo $_SESSION['username'] ?>.jpg " />
    <ul class="inline-list">
      <td></td>
      <td class="button"><?php echo date("d/m/Y H:m:s");  ?></td>
      <td>User:</td>
      <td> <a class="button" href="../"><?php echo $_SESSION['username'];  ?></a></td>
      <td> <a class="button" href="agores.php">ADD Stock</a></td>
      <td><a class="button" href="logout.php">logout</a></td>
    </ul>

  </div>
  <div class="row">
    <div class="small-9 column panel">
      <?php echo $results; ?>
    </div>
    <div class="small-3 column">
      <p class="panel">
      </p>
      <form action="" method="post">
        <input type="text" name="name" value="<?php echo $name; ?>" />
        <input type="text" name="telephone" value="<?php echo $telephone; ?>" />
        <input type="text" name="email" value="<?php echo $email; ?>" />
        <input type="submit" class="button" value="Update" />
      </form>
    </div>
  </div>
  <div class="panel">
    2015. Erp Dakoutros.gr
    <a id="saled" href="#"><?php echo $totalsales20; ?></a>
    <a id="saled" href="#"><?php echo   $totaltoday; ?></a>
  </div>

  <script src="js/vendor/jquery.js"></script>
  <script src="js/foundation.min.js"></script>
  <script>
    $(document).foundation();
  </script>

  <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js"></script>
  <!-- Load custom js -->
  <script type="text/javascript" src="custom.js"></script>


  <script>
    $(document).on('ready', function() {
      console.log('ready');

      let $actionButton = jQuery('.actionbutton');
      $actionButton.on('click', function() {
        $this = $(this);
        console.log('clicked');
        var saleId = jQuery(this).data("saleid");
        var action = jQuery(this).data("action");
        var unit = jQuery(this).data("unit");
        var code = jQuery(this).attr("data-code");
        console.log(code);
        var request = jQuery.ajax({
          url: "client_payment.php",
          method: "POST",
          data: {
            saleid: saleId,
            action: action,
            unit: unit,
            code: code
          },
          dataType: "html"
        });

        request.done(function(msg) {
          console.log('done');
          console.log(msg);
          $this.html(msg);
          location.reload();
        });

        request.fail(function(jqXHR, textStatus) {
          alert("Request failed: " + textStatus);
        });
      });
    });
  </script>

</body>

</html>