<?php
$serverName = "DESKTOP-CL51O4H\\SQLEXPRESS";
$connectionOptions = [
  "Database"=>"cheque",
  "Uid"=>"App",
  "PWD"=>"cheque@321"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if (!$conn) {
    die(print_r(sqlsrv_errors(), true));
}
?>
