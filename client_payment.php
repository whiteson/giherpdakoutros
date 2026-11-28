<?php
session_start();
// include_once('lock.php');
$user_id = $_SESSION['userid'];
include_once('db.php');
// global $conn;

$saleid = $_GET['saleid'];
$action = $_GET['action'];

$now = date('d/m/Y');

if ($action === 'pay' && $saleid !== '') {
  //update date time noe on sales client status per sale id 
  $sql = "UPDATE erp.Sales	SET client_status='$now' WHERE id='$saleid'";
  $conn->query($sql);
  echo $now;
  return $now;
} elseif ($action === 'cancel') {
  $sql = "UPDATE erp.Sales	SET client_status='' WHERE id='$saleid'";
  $conn->query($sql);
  echo 'Η πληρωμή Ακυρώθηκε';
} elseif ($action === 'return') {
  $unit = intval($_GET['unit']);
  $code = $_GET['code'];

  $sql = "UPDATE erp.Sales	SET unit=unit*(-1) WHERE id='$saleid'";
  $conn->query($sql);
  //return to stock
  $sql = "UPDATE erp.stock	SET unit=unit + $unit WHERE code='$code'";
  $conn->query($sql);
  echo 'Επιστροφή';
} else {
  echo 'no action, or sale id specified exit;';
}
exit;
