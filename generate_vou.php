<?php


require_once 'db.php';

// Clear any prior output to prevent PDF header errors
if (ob_get_length()) {
    ob_end_clean();
}

require_once('tcpdf/tcpdf.php');

$voucherNo = $_GET['voucher_no'] ?? '';




// Fetch voucher
$voucherSql = "SELECT * FROM vouchers WHERE voucher_no = ?";
$voucherParams = [$voucherNo];
$voucherStmt = sqlsrv_query($conn, $voucherSql, $voucherParams);
$voucher = sqlsrv_fetch_array($voucherStmt, SQLSRV_FETCH_ASSOC);

// Fetch company
$companySql = "SELECT company_name, address, contact FROM companies WHERE company_name = ?";
$companyParams = [$voucher['company']];
$companyStmt = sqlsrv_query($conn, $companySql, $companyParams);
$company = sqlsrv_fetch_array($companyStmt, SQLSRV_FETCH_ASSOC);

// Fetch customer
$customerSql = "SELECT customer_name, address FROM customers WHERE customer_name = ?";
$customerParams = [$voucher['customer']];
$customerStmt = sqlsrv_query($conn, $customerSql, $customerParams);
$customer = sqlsrv_fetch_array($customerStmt, SQLSRV_FETCH_ASSOC);

// Fetch invoices
$invoiceSql = "SELECT invo_no, description, invo_date, amount FROM invoices WHERE voucher_no = ?";
$invoiceParams = [$voucherNo];
$invoiceStmt = sqlsrv_query($conn, $invoiceSql, $invoiceParams);

// Setup PDF
$pdf = new TCPDF('L', 'mm', array(215, 140), true, 'UTF-8', false);
$pdf->SetMargins(15, 8, 15);
$pdf->SetAutoPageBreak(true, -15);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->AddPage();
$pdf->SetFont('times', '', 9);

// Image paths
$leftImage = 'SgcsLogo.jpg';
$rightImage = 'dsilogo.jpg';

// Estimate layout dimensions
$pageHeight = 140;
$topMargin = 8;
$bottomMargin = 8;
$usableHeight = $pageHeight - $topMargin - $bottomMargin;
$headerHeight = 60;
$invoiceAreaHeight = $usableHeight - $headerHeight;
$rowHeight = 8;
$maxInvoiceRows = floor($invoiceAreaHeight / $rowHeight);


// Fetch and store invoices
$invoices = [];
$total = 0;

while ($row = sqlsrv_fetch_array($invoiceStmt, SQLSRV_FETCH_ASSOC)) {
    $invoices[] = $row;
    $total += $row['amount'];
}

$actualInvoiceRows = count($invoices);
$emptyRowsCount = max(0, $maxInvoiceRows - $actualInvoiceRows);

// Build invoice rows
$invoiceRows = '';
foreach ($invoices as $row) {
    $invoiceRows .= '
    <tr>
        <td style="border-left: 1px solid black;">' . htmlspecialchars($row['invo_no']) . '</td>
        <td style="border-left: 1px solid black;">' . htmlspecialchars($row['invo_date']->format('Y-m-d')) . '</td>
        <td style="border-left: 1px solid black;" colspan="5">' . htmlspecialchars($row['description']) . '</td>
        <td style="border-left: 1px solid black; border-right: 1px solid black;" align="right">' . number_format($row['amount'], 2) . '</td>
    </tr>';
}




for ($i = 0; $i < $emptyRowsCount; $i++) {
    $invoiceRows .= '
    <tr>
        <td style="border-left: 1px solid black;">&nbsp;</td>
        <td style="border-left: 1px solid black;"></td>
        <td style="border-left: 1px solid black;" colspan="5"></td>
        <td style="border-left: 1px solid black; border-right: 1px solid black;"></td>
    </tr>';
}

$totalWords = strtoupper(convertNumberToWords($total)) . ' ONLY';

// Build HTML
$html = '
<table style="width:100%; border-collapse: collapse;">
  <tr>
    <td style="width:70%; text-align: left; vertical-align: top; padding: 0;">
        <table style="width:100%; padding: 0; border-collapse: collapse;">
            <tr>
                <td style="width:60px;">
                  <img src="' . $leftImage . '" width="50" height="50">
                </td>
                <td style="padding-left: 10px; width:90%;">
                    <span style="font-size: 15px; font-weight: bold;">' . htmlspecialchars($company['company_name']) . '</span><br>
                    <span style="font-size: 10px;">' . htmlspecialchars($company['address']) . '</span><br>
                    <span style="font-size: 10px;">' . htmlspecialchars($company['contact']) . '</span>
                </td>
            </tr>
        </table>
    </td>
    <td style="width:30%; text-align: right; vertical-align: top; padding: 0; margin-tip:0;">
      <img src="' . $rightImage . '" width="auto" height="30"><br>
      <span style="font-size: 12px; font-weight: bold;">PAYMENT VOUCHER</span>
    </td>
  </tr>
</table>

<table cellpadding="4" style="width: 100%; border-collapse: collapse;">
    <tr>
        <td border="1" rowspan="2" colspan="6">
            <b>PAYER : M/s' . htmlspecialchars($voucher['customer']) . '</b>
            <p style="padding-left: 70px;">' . htmlspecialchars($customer['address']) . '</p>
        </td>
        <td border="1" style="">Voucher No:</td>
        <td border="1">' . htmlspecialchars($voucher['voucher_no']) . '</td>
    </tr>
    <tr>
        <td border="1" style="">Date:</td>
        <td border="1">' . htmlspecialchars($voucher['v_date']->format('Y-m-d')) . '</td>
    </tr>
    <tr>
        <td border="1" colspan="6">' . (isset($voucher['vou_description']) ? htmlspecialchars($voucher['vou_description']) : '') . '</td>
        <td border="1">Cheque No:</td>
        <td border="1">' . htmlspecialchars($voucher['cheque_no']) . '</td>
    </tr>
    <tr>
        <th border="1" style="font-weight: bold;">Invoice No</th>
        <th border="1" style="font-weight: bold;">Invoice Date</th>
        <th border="1" colspan="5" style="font-weight: bold;">Details/Description</th>
        <th border="1" style="font-weight: bold;">Amount(RS)</th>
    </tr>
    <tbody>
        ' . $invoiceRows . '
    </tbody>
</table>

<table border="1" cellpadding="4" style="width: 100%; border-collapse: collapse;">
    <tr style="height:23px;">
        <td colspan="6" style="height:23px;">' . $totalWords . '</td>
        <th style="font-weight: bold; height:23px;">Total Amount</th>
        <th align="right" style="font-weight: bold; height:23px;">' . number_format($total, 2) . '</th>
    </tr>
    <tr style="height:28px;">
        <td style="height:28px;">Prepared By</td>
        <td style="height:28px;"></td>
        <td style="height:28px;">Checked By</td>
        <td style="height:28px;"></td>
        <td style="height:28px;">Authorised By</td>
        <td style="height:28px;"></td>
        <td style="height:28px;">Received By</td>
        <td style="height:28px;"></td>
    </tr>
</table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output("Voucher_$voucherNo.pdf", 'D');

function convertNumberToWords($number) {
    if (class_exists('NumberFormatter')) {
        $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
        return $f->format($number);
    }
    return $number;
}
