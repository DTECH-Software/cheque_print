<?php
$voucherNo = $_GET['voucher_no'] ?? '';
if (empty($voucherNo)) die("Missing voucher number");

$chequePdf = "temp/cheque_$voucherNo.pdf";
$voucherPdf = "temp/voucher_$voucherNo.pdf";

file_put_contents($chequePdf, file_get_contents("http://localhost/CQ/generate_cheque.php?voucher_no=$voucherNo"));
file_put_contents($voucherPdf, file_get_contents("http://localhost/CQ/generate_vou.php?voucher_no=$voucherNo"));

$zipFile = "temp/voucher_$voucherNo.zip";
$zip = new ZipArchive();
if ($zip->open($zipFile, ZipArchive::CREATE) === TRUE) {
    $zip->addFile($chequePdf, "cheque_$voucherNo.pdf");
    $zip->addFile($voucherPdf, "voucher_$voucherNo.pdf");
    $zip->close();
} else {
    die("Could not create ZIP");
}

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="voucher_' . $voucherNo . '.zip"');
header('Content-Length: ' . filesize($zipFile));
readfile($zipFile);

unlink($chequePdf);
unlink($voucherPdf);
unlink($zipFile);
