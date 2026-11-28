<?php
session_start();
include_once('lock.php');
include_once('db.php');

$allowed = array(30, 60, 90, 180, 365);
$days = isset($_GET['days']) ? (int)$_GET['days'] : 90;
if (!in_array($days, $allowed, true)) {
    $days = 90;
}

$sold = array();
$sales = $conn->query("
SELECT s.item_id AS code, SUM(s.unit) AS sold
FROM Sales s
INNER JOIN Orders o ON o.id = s.order_id
WHERE o.datetime >= DATE_SUB(NOW(), INTERVAL $days DAY)
GROUP BY s.item_id
");
foreach ($sales as $sale) {
    $sold[$sale['code']] = (float)$sale['sold'];
}

$stock = array();
foreach ($conn->query("SELECT code, SUM(unit) AS stock_unit FROM stock GROUP BY code") as $item) {
    $stock[$item['code']] = (float)$item['stock_unit'];
}

$minimums = array();
foreach ($conn->query("SELECT code, MAX(orderquantity) AS orderquantity FROM minorder WHERE orderquantity > 0 GROUP BY code") as $item) {
    $minimums[$item['code']] = (float)$item['orderquantity'];
}

$needed = array();
foreach ($sold as $code => $soldUnits) {
    $stockUnits = isset($stock[$code]) ? $stock[$code] : 0;
    if ($stockUnits < $soldUnits) {
        $needed[$code] = true;
    }
}
foreach ($minimums as $code => $minimum) {
    $stockUnits = isset($stock[$code]) ? $stock[$code] : 0;
    if ($stockUnits < $minimum) {
        $needed[$code] = true;
    }
}

$descriptions = array();
$imports = array();
if (count($needed) > 0) {
    $quoted = array();
    foreach (array_keys($needed) as $code) {
        $quoted[] = $conn->quote($code);
    }
    $in = implode(',', $quoted);
    foreach ($conn->query("SELECT code, MAX(description) AS description FROM Items2 WHERE code IN ($in) GROUP BY code") as $item) {
        $descriptions[$item['code']] = $item['description'];
    }
    foreach ($conn->query("
        SELECT g.code, g.units AS last_units, g.date AS last_import
        FROM agores g
        INNER JOIN (
            SELECT code, MAX(id) AS id
            FROM agores
            WHERE code IN ($in)
            GROUP BY code
        ) latest ON latest.id = g.id
    ") as $item) {
        $imports[$item['code']] = $item;
    }
}

$rows = array();
foreach (array_keys($needed) as $code) {
    $stockUnits = isset($stock[$code]) ? $stock[$code] : 0;
    $soldUnits = isset($sold[$code]) ? $sold[$code] : 0;
    $minimum = isset($minimums[$code]) ? $minimums[$code] : 0;
    $gap = $soldUnits - $stockUnits;
    if ($minimum > 0 && ($minimum - $stockUnits) > $gap) {
        $gap = $minimum - $stockUnits;
    }
    if ($gap < 0) {
        $gap = 0;
    }
    $rows[] = array(
        'code' => $code,
        'description' => isset($descriptions[$code]) ? $descriptions[$code] : '',
        'stock_unit' => $stockUnits,
        'sold' => $soldUnits,
        'suggest' => (int)ceil($gap),
        'last_import' => isset($imports[$code]) ? $imports[$code]['last_import'] : '',
        'last_units' => isset($imports[$code]) ? $imports[$code]['last_units'] : null,
        'orderquantity' => $minimum > 0 ? $minimum : null,
    );
}
usort($rows, function ($a, $b) {
    if ($a['suggest'] === $b['suggest']) {
        return strcmp($a['code'], $b['code']);
    }
    return ($a['suggest'] < $b['suggest']) ? 1 : -1;
});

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
    <title>Ειδοποίηση αποθέματος - Dakoutros</title>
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
    <h4>Ειδοποίηση αποθέματος για παραγγελία</h4>
    <p>
        Κωδικοί που το απόθεμα δεν φτάνει τις πωλήσεις των τελευταίων <?php echo (int)$days; ?> ημερών.
        Η στήλη «Να παραγγελθεί» είναι η ποσότητα που λείπει για το εργοστάσιο.
    </p>
    <form method="get" action="notify_stock.php">
        <label>Πωλήσεις τελευταίων
            <select name="days">
                <?php foreach ($allowed as $option): ?>
                    <option value="<?php echo $option; ?>" <?php echo $option === $days ? 'selected' : ''; ?>><?php echo $option; ?> ημέρες</option>
                <?php endforeach; ?>
            </select>
        </label>
        <input type="submit" class="button tiny" value="Υπολογισμός">
    </form>
    <p><b><?php echo count($rows); ?></b> κωδικοί για παραγγελία.</p>
</div>

<div class="row">
    <table id="notify" class="display">
        <thead>
            <tr>
                <th>Κωδικός</th>
                <th>Περιγραφή</th>
                <th>Απόθεμα</th>
                <th>Πωλήσεις</th>
                <th>Να παραγγελθεί</th>
                <th>Τελευταία αγορά</th>
                <th>Ποσ. αγοράς</th>
                <th>Όριο παραγγελίας</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['code']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td><?php echo erp_num($row['stock_unit']); ?></td>
                <td><?php echo erp_num($row['sold']); ?></td>
                <td><?php echo (int)$row['suggest']; ?></td>
                <td><?php echo $row['last_import'] ? htmlspecialchars($row['last_import']) : ''; ?></td>
                <td><?php echo $row['last_units'] !== null ? erp_num($row['last_units']) : ''; ?></td>
                <td><?php echo $row['orderquantity'] !== null ? (int)$row['orderquantity'] : ''; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
$(document).ready(function () {
    $('#notify').DataTable({
        pageLength: 25,
        order: [[4, 'desc']],
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'print']
    });
});
</script>
</body>
</html>
