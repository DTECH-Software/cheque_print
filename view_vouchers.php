<?php


require 'auth.php';
require_once 'db.php';


// DELETE voucher and invoices
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_voucher'])) {
    $voucherNo = $_POST['voucher_no'] ?? '';
    if (!empty($voucherNo)) {
        $stmt1 = sqlsrv_prepare($conn, "DELETE FROM invoices WHERE voucher_no = ?", [$voucherNo]);
        sqlsrv_execute($stmt1);

        $stmt2 = sqlsrv_prepare($conn, "DELETE FROM vouchers WHERE voucher_no = ?", [$voucherNo]);
        sqlsrv_execute($stmt2);

        echo "Voucher deleted successfully.";
    } else {
        echo "Voucher number is missing.";
    }
    exit;
}

// LOAD invoices for voucher
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['load_invoice'])) {
    $voucherNo = $_POST['voucher_no'] ?? '';
    if (!empty($voucherNo)) {
        $stmt = sqlsrv_prepare($conn, "SELECT invo_no AS invoice_no, description, amount FROM invoices WHERE voucher_no = ?", [$voucherNo]);
        sqlsrv_execute($stmt);

        $total = 0;
        echo "<table class='table table-sm'><thead><tr><td>Invoice No</td><td>Description</td><td>Amount</td></tr></thead><tbody>";
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['invoice_no']) . "</td>
                    <td>" . htmlspecialchars($row['description']) . "</td>
                    <td>" . number_format($row['amount'], 2) . "</td>
                  </tr>";
            $total += $row['amount'];
        }
        echo "</tbody></table>";
        echo "<div class='fw-bold'>Total: " . number_format($total, 2) . "</div>";
        //echo '<a href="download_zip.php?voucher_no=' . urlencode($voucherNo) . '" class="btn btn-primary btn-sm mt-2">Print</a>';
        //echo "<a href='generate_vou.php?voucher_no=" . urlencode($voucherNo) . "' class='btn btn-primary btn-sm mt-2' target='_blank'>Print</a>";
        //echo "<a href='generate_cheque.php?voucher_no=" . urlencode($voucherNo) . "' class='btn btn-primary btn-sm mt-2' target='_blank'>Print</a>";


        echo "<div class='d-flex gap-2'>
                <a  href='generate_cheque.php?voucher_no=" . urlencode($voucherNo) . "' class='btn btn-sm' style='background-color: #93c5fd;' id='1Btn'>Cheque</a>
                <a  href='generate_vou.php?voucher_no=" . urlencode($voucherNo) . "' class='btn btn-sm' style='background-color: #a5b4fc;' id='2Btn'>Voucher</a>
              </div>";



    }
    exit;
}

// AJAX load vouchers filtered by company and/or customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    $company = $_POST['company'] ?? '';
    $customer = $_POST['customer'] ?? '';

    $sql = "SELECT * FROM vouchers WHERE 1=1";
    $params = [];

    if (!empty($company)) {
        $sql .= " AND company = ?";
        $params[] = $company;
    }

    if (!empty($customer)) {
        $sql .= " AND customer = ?";
        $params[] = $customer;
    }

    $sql .= " ORDER BY voucher_no DESC";

    $stmt = sqlsrv_prepare($conn, $sql, $params);
    sqlsrv_execute($stmt);

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        // Format date fields if they are DateTime objects
        $voucherDate = is_object($row['v_date']) ? $row['v_date']->format('Y-m-d') : $row['v_date'];
        $chequeDate = is_object($row['q_date']) ? $row['q_date']->format('Y-m-d') : $row['q_date'];

        echo "<tr class='voucher-row' data-voucher='" . htmlspecialchars($row['voucher_no']) . "'>
                <td>" . htmlspecialchars($row['voucher_no']) . "</td>
                <td>" . htmlspecialchars($row['company']) . "</td>
                <td>" . htmlspecialchars($row['customer']) . "</td>
                <td>" . htmlspecialchars($voucherDate) . "</td>
                <td>" . htmlspecialchars($row['cheque_no']) . "</td>
                <td>" . htmlspecialchars($chequeDate) . "</td>
                <td>
                  <button class='btn btn-danger btn-sm delete-voucher' data-voucher='" . htmlspecialchars($row['voucher_no']) . "'>−</button>
                </td>
              </tr>
              <tr class='invoice-row' style='display:none;'>
                <td colspan='7'>
                  <div class='invoice-details text-bg-light p-3 rounded'>Loading...</div>
                </td>
              </tr>";
    }
    exit;
}

// Fetch companies and customers for dropdowns (use sqlsrv_query)
$companies = sqlsrv_query($conn, "SELECT company_name FROM companies");
$customers = sqlsrv_query($conn, "SELECT customer_name FROM customers");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-pap6rGdGc7Zp2DJIBLZK6+fG1fZ8RP7kby0cZlLBIV3tK0N5IS+vK0vClbJt5IfZf1F8D2XgBBybc1Lv8kSCVw==" crossorigin="anonymous" referrerpolicy="no-referrer" />  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    #voucherTable tbody td { border: none !important; }
    #voucherTable tbody td:not(:last-child) { padding-right: 15px; }
    .invoice-details {
      background:rgba(249, 249, 249, 0.82);
      color: #0d3c61; 
    }
    .invoice-details table td,
    .invoice-details table th,
    .invoice-details .fw-bold,
    .invoice-details button {
      color: #0d3c61 !important;
    }
    .voucher-row:hover { cursor: pointer; background:rgba(241, 241, 241, 0.46); }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>

<div class="container mt-5">
  <div class="row mb-3">
    <div class="col-md-4">
      <label for="company" class="form-label">Company</label>
      <select id="company" class="form-select">
        <option value="">--</option>
        <?php while ($row = sqlsrv_fetch_array($companies, SQLSRV_FETCH_ASSOC)): ?>
          <option value="<?= htmlspecialchars($row['company_name']) ?>"><?= htmlspecialchars($row['company_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>

    <div class="col-md-4">
      <label for="customer" class="form-label">Customer</label>
      <select id="customer" class="form-select">
        <option value="">--</option>
        <?php while ($row = sqlsrv_fetch_array($customers, SQLSRV_FETCH_ASSOC)): ?>
          <option value="<?= htmlspecialchars($row['customer_name']) ?>"><?= htmlspecialchars($row['customer_name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
  </div><br>

  <table class="table table-bordered table-sm" id="voucherTable">
    <thead class="table-light">
      <tr>
        <th>Voucher No</th>
        <th>Company</th>
        <th>Customer</th>
        <th>Voucher Date</th>
        <th>Cheque No</th>
        <th>Cheque Date</th>
        <th></th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>

<script>
function loadVouchers() {
  const company = $('#company').val();
  const customer = $('#customer').val();
  $.post('', { ajax: true, company, customer }, function(response) {
    $('#voucherTable tbody').html(response);
  });
}

$(document).ready(function () {
  loadVouchers();

  $('#company, #customer').on('change', function () {
    loadVouchers();
  });

  $('#voucherTable').on('click', '.delete-voucher', function (e) {
    e.stopPropagation();
    const voucherNo = $(this).data('voucher');
    if (!confirm("Are you sure you want to delete this voucher and its invoices?")) return;
    $.post('', { delete_voucher: true, voucher_no: voucherNo }, function(response) {
      alert(response);
      loadVouchers();
    });
  });

  $('#voucherTable').on('click', '.voucher-row', function () {
    const row = $(this);
    const voucherNo = row.data('voucher');
    const nextRow = row.next('.invoice-row');

    if (nextRow.is(':visible')) {
      nextRow.hide();
      return;
    }

    $('.invoice-row').hide();
    nextRow.show().find('.invoice-details').html('Loading...');

    $.post('', { load_invoice: true, voucher_no: voucherNo }, function (data) {
      nextRow.find('.invoice-details').html(data);
    });
  });
});
</script>

</body>
</html>
