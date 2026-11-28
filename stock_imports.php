<?php
session_start();
include_once('lock.php');
include_once('db.php');

$products = $conn->query("
SELECT
  s.code,
  i.description,
  s.stock_unit,
  IFNULL(a.imported, 0) AS imported,
  IFNULL(a.import_count, 0) AS import_count,
  a.last_import
FROM (
  SELECT code, SUM(unit) AS stock_unit
  FROM stock
  GROUP BY code
) s
LEFT JOIN (
  SELECT code, MAX(description) AS description
  FROM Items2
  GROUP BY code
) i ON i.code = s.code
LEFT JOIN (
  SELECT code, SUM(units) AS imported, COUNT(*) AS import_count, MAX(date) AS last_import
  FROM agores
  GROUP BY code
) a ON a.code = s.code
WHERE (s.stock_unit IS NOT NULL AND s.stock_unit <> 0) OR a.code IS NOT NULL
ORDER BY a.last_import DESC
");

$latest = $conn->query("
SELECT
  g.id,
  g.code,
  g.date,
  g.units,
  s.stock_unit,
  i.description
FROM agores g
LEFT JOIN (
  SELECT code, SUM(unit) AS stock_unit
  FROM stock
  GROUP BY code
) s ON s.code = g.code
LEFT JOIN (
  SELECT code, MAX(description) AS description
  FROM Items2
  GROUP BY code
) i ON i.code = g.code
ORDER BY g.id DESC
LIMIT 200
");

function erp_num($value)
{
    return number_format((float)$value, 3, '.', '');
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Απόθεμα και Αγορές - Dakoutros</title>
    <link rel="stylesheet" href="css/foundation.css" />
    <link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.js"></script>
</head>
<body>
<div class="row panel">
    <ul class="inline-list">
        <li><?php echo date("d/m/Y H:i:s"); ?></li>
        <li>Όνομα Χρήστη: <a href="profile.php"><?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
        <li><a href="index.php">Προσφορές</a></li>
        <li><a href="agores.php">Εισαγωγή αγοράς</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
    <h4>Απόθεμα και αγορές</h4>
    <p>Τρέχον απόθεμα από τον πίνακα stock, δίπλα στο σύνολο των εισαγωγών από τον πίνακα agores.</p>
</div>

<div class="row">
    <h5>Ανά κωδικό</h5>
    <table id="products" class="display">
        <thead>
            <tr>
                <th>Κωδικός</th>
                <th>Περιγραφή</th>
                <th>Απόθεμα</th>
                <th>Σύνολο αγορών</th>
                <th>Φορές</th>
                <th>Τελευταία εισαγωγή</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['code']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td><?php echo erp_num($row['stock_unit']); ?></td>
                <td><?php echo erp_num($row['imported']); ?></td>
                <td><?php echo (int)$row['import_count']; ?></td>
                <td><?php echo $row['last_import'] ? htmlspecialchars($row['last_import']) : ''; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="row" style="margin-top:2rem">
    <h5>Τελευταίες 200 εισαγωγές</h5>
    <table id="latest" class="display">
        <thead>
            <tr>
                <th>Ημ/νία</th>
                <th>Κωδικός</th>
                <th>Περιγραφή</th>
                <th>Ποσότητα εισαγωγής</th>
                <th>Απόθεμα τώρα</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($latest as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['date']); ?></td>
                <td><?php echo htmlspecialchars($row['code']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td><?php echo erp_num($row['units']); ?></td>
                <td><?php echo erp_num($row['stock_unit']); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
$(document).ready(function () {
    var buttons = ['copy', 'csv', 'excel', 'print'];
    $('#products').DataTable({
        pageLength: 25,
        order: [[5, 'desc']],
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        dom: 'Bfrtip',
        buttons: buttons
    });
    $('#latest').DataTable({
        pageLength: 25,
        order: [[0, 'desc']],
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        dom: 'Bfrtip',
        buttons: buttons
    });
});
</script>
</body>
</html>
