<?php
session_start();
include_once('db.php');
if (!isset($_GET['year'])) {
  $year = intval(date('Y'));
} else {
  $year = $_GET['year'];
}
if (!isset($_GET['year_from'])) {
  $prev_year = $year - 1;
  $from = $prev_year . ' 00:00:00';
  $till = $year . ' 00:00:00';
} else {
  $prev_year = $_GET['year_from'];
  $from = $prev_year . ' 00:00:00';
  $till = $year . ' 00:00:00';
}

$sql = "SELECT
sum(Sales.total) as total,
count(Sales.total) as customers,
sum(Sales.unit) as quantities,
avg(Sales.price) as avgprice,
Sales.item_id
FROM
Sales
inner join Orders on
Orders.id = Sales.order_id 
where UNIX_TIMESTAMP(Orders.datetime) BETWEEN UNIX_TIMESTAMP('$from') AND UNIX_TIMESTAMP('$till') 
GROUP BY Sales.item_id ; ";
echo $sql;
$totalsales = [];
$sales = $conn->query($sql);
$table_lines = '';
foreach ($sales as $sale) {
  $item_id = $sale['item_id'];
  $total = $sale['total'];
  $customers = $sale['customers'];
  $quantities = $sale['quantities'];
  $avgprice = $sale['avgprice'];

  $table_lines .= '<tr>
  <td>' . $item_id . '</td>
  <td>' . $customers . '</td>
  <td>' . $avgprice . '</td>
  <td>' . $quantities . '</td>
  <td>' . $total . '</td>
  </tr>';
}

// var_dump($totalsales);
?>

<!DOCTYPE html>
<html>

<head>

  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.css">
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
  <link rel="stylesheet" type="text/css" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">


  https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css


  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>




  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>



</head>

<body>
  <h1>Sales Reports</h1>
  <hr>
  <p>
  <form action="" method="get">
    <label>Year From<input id="datepickerFrom" type="text" name="year_from" placeholder="2019" value="<?php echo $prev_year; ?>"></label>
    <label>Year Till<input id="datepickerTill" type="text" name="year" placeholder="2020" value="<?php echo $year; ?>"></label>
    <input type="submit" name="submit" value="submit">
  </form>
  <article>
    <header>
      <h3>GeeksforGeeks Learning</h3>



      <table id="table_id" class="display">
        <thead>
          <tr>
            <th>Item Code</th>
            <th>Customers</th>
            <th>Avg Price</th>
            <th>Quantities</th>
            <th>Sales in EUR</th>
          </tr>
        </thead>
        <tbody>
          <?php echo $table_lines; ?>
        </tbody>
      </table>



    </header>
  </article>

  <script>
    $(document).ready(function() {
      $('#table_id').DataTable({
        lengthMenu: [
          [25, 50, -1],
          [25, 50, 'All'],
        ],
        "paging": true,
        dom: 'Bfrtip',
        "ordering": true,
        "order": [],
        buttons: [
          'copy', 'csv', 'excel', 'pdf', 'print'
        ]
      });
    });
  </script>

  <script>
    $(function() {
      $("#datepickerFrom").datepicker({dateFormat: "yy-mm-dd"});
      $("#datepickerTill").datepicker({dateFormat: "yy-mm-dd"});
    });
  </script>


</body>

</html>