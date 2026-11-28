<?php
// session_start();
include_once('db.php');
// header("Content-Type: text/plain");

$sql = "SELECT * FROM `Items2` 
inner join `stock` 
on `Items2`.`code` = `stock`.`code` ";
//echo "code;description;stock;kostos;\n";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DataTables with Excel Export</title>


    <link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.css" rel="stylesheet">
<link href="https://cdn.datatables.net/autofill/2.6.0/css/autoFill.dataTables.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.css" rel="stylesheet">
 
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.js"></script>
<script src="https://cdn.datatables.net/autofill/2.6.0/js/dataTables.autoFill.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.js"></script>

</head>
<body>

    <table id="example" class="display">
        <thead>
            <tr>
                <th>CODE</th>
                <th>DESCRIPTION</th>
                <th>STOCK</th>
                <th>COST</th>
            </tr>
        </thead>
        <tbody>
<?php

        foreach($conn->query($sql) as $row):

$code = $row['code'];
$description = $row['description'];
$stock = $row['unit'];

$stock = str_replace ( '.' , ',' , $stock );
$info = $row['grdColRemarks'];
preg_match('/[ΚΟ].?(\d+[,]?\d+)/', $info , $matches);

$info2 = $matches[0];
$info3 = "<tr><td>".$info."</td></tr>";
$info3 .= "<tr><td>".$info2."</td></tr>";
$info2=(string)$info2;
preg_match("/\d+\.\d++/", $info2 , $info5);

    if (!isset($matches[1])) {
    // if (in_array($code, $missing)) {

    $info = $row['grdColRemarks'];
// preg_match('/[ΚΟ].?(\d+[,]?\d+)/', $info , $matches);
preg_match('/[ΚOΚΟ]\/([\d,.]+)/iu', $info , $matches);
// echo $info;echo ':';echo $code;echo ' ';
//     var_dump($matches);
//     echo '<br>';
} else {
//    continue;
}
if($stock==='0' || $stock===null || $stock===0 || $stock==='' )
{
continue;
}
else
{
    $stock = str_replace(',','.',$stock);
    $matches[1] = str_replace(',','.',$matches[1]);
    ?>

<tr>
                <td><?php echo $code;?></td>
                <td><?php echo $description;?></td>
                <td><?php echo $stock;?></td>
                <td><?php echo $matches[1];?></td>
            </tr>

 <?php 
}
endforeach;
?>

        
            
        </tbody>
    </table>

    <script>
        const $ = jQuery;
        $(document).ready(function () {
            $('#example').DataTable( {
                lengthMenu: [
        [10, 25, 50, -1],
        [10, 25, 50, 'All']
    ],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    } );
        });
    </script>

</body>
</html>
