<?php
if (ob_get_length()) {
    ob_end_clean();
}

require_once('tcpdf/tcpdf.php');
require_once 'db.php';


$voucherNo = $_GET['voucher_no'] ?? '';



$voucherQuery = "SELECT * FROM vouchers WHERE voucher_no = ?";
$voucherParams = [$voucherNo];
$voucherStmt = sqlsrv_query($conn, $voucherQuery, $voucherParams);
$voucher = sqlsrv_fetch_array($voucherStmt, SQLSRV_FETCH_ASSOC);

$customerSql = "SELECT customer_name, address FROM customers WHERE customer_name = ?";
$customerParams = [$voucher['customer']];
$customerStmt = sqlsrv_query($conn, $customerSql, $customerParams);
$customer = sqlsrv_fetch_array($customerStmt, SQLSRV_FETCH_ASSOC);

$invoiceSql = "SELECT amount FROM invoices WHERE voucher_no = ?";
$invoiceParams = [$voucherNo];

$invoiceStmt = sqlsrv_query($conn, $invoiceSql, $invoiceParams);
$invoices = [];
$total = 0;

while ($row = sqlsrv_fetch_array($invoiceStmt, SQLSRV_FETCH_ASSOC)) {
    $invoices[] = $row;
    $total += $row['amount'];
}


$totalWords = strtoupper(convertNumberToWords($total)) . ' ONLY';
$formattedDate = formatChequeDate($voucher['v_date']);

$pdf = new TCPDF('L', 'mm', array(195, 85), true, 'UTF-8', false);
$pdf->SetMargins(17, 7, 0);
$pdf->SetAutoPageBreak(false);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 11);


$html = '

<table>

<tr>
  <td colspan="5"></td>
  <td colspan="4" style="text-align: right;">
    
  </td>
</tr>

<tr>
  <td colspan="5"></td>
  <td colspan="4" style="">
    <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $formattedDate . '</b>
  </td>
</tr>

<tr>
<td></td><td></td>
  <td colspan="7" style="font-size: 8px;">
    <p style="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . htmlspecialchars($voucher['customer']) . '</p>
  </td>
</tr>

<tr>
<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
</tr>

<tr style="">
    <td></td><td></td>
<td colspan="4" style="font-size: 8px;">

  <table cellpadding="0" cellspacing="0">
    <tr>
      <td style="">
        
      </td>
      <td colspan="7">
        ' . $totalWords . ' .................
      </td>
    </tr>
  </table>

</td>

  <td colspan="3"></td>
</tr>



<tr>
<td></td><td></td><td></td><td></td><td></td><td></td>
<td colspan="3"><b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;***** ' . number_format($total, 2) . '</b></td>
</tr>

<tr>
<td></td><td></td><td></td><td></td><td></td><td></td>
<td colspan="3"></td>
</tr>

<tr>
<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
</tr>


</table>

';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output("Cheque_$voucherNo.pdf", 'D');

function convertNumberToWords($number) {
    if (class_exists('NumberFormatter')) {
        $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
        return $f->format($number);
    }
    return $number;
}

function formatChequeDate($dateStr) {
    if ($dateStr instanceof DateTime) {
    $dateStr = $dateStr->format('Y-m-d');
    }
    $parts = explode('-', $dateStr);

    if (count($parts) !== 3) return htmlspecialchars($dateStr);

    $year = substr($parts[0], 2);
    $month = $parts[1];
    $day = $parts[2];


$dayMonth = implode(str_repeat('&nbsp;', 3), str_split($day . $month));
$yearSpaced = implode(str_repeat('&nbsp;', 3), str_split($year));

return $dayMonth . str_repeat('&nbsp;', 11) . $yearSpaced;
}
