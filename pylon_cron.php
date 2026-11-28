
<?php
// $time = date('Y-m-d-h-m');
// echo $time;
// shell_exec('mysqldump -ppetros -uthemis1989' );

$dir = "/media/petros/GIGASTONE/";
$filename = "backup" . date("YmdHis") . ".sql";

$db_host = "localhost";
$db_username = "petros";
$db_password = "themis1989";
$db_database = "erp";

$cmd = "mysqldump -h {$db_host} -u {$db_username} --password={$db_password} {$db_database}  > {$dir}{$filename}";
exec($cmd);
// exec("cat {$dir}{$filename}");
// header("Content-type: application/octet-stream");
// header("Content-Disposition: attachment; filename=\"$filename\"");

// passthru("cat {$dir}{$filename}");

?>